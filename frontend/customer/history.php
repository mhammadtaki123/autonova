<?php
require_once __DIR__ . '/../../backend/config.php';
if (!isLoggedIn()) redirect('frontend/login.php');
if (isAdmin())     redirect('frontend/admin/dashboard.php');

$db  = getDB();
$uid = (int)$_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT
        b.booking_id, b.booking_date, b.booking_time, b.status, b.notes, b.created_at, b.updated_at,
        s.name AS service_name, s.price, s.duration_min,
        p.amount, p.status AS pay_status, p.method, p.transaction_ref, p.paid_at,
        v.year AS v_year, v.make AS v_make, v.model AS v_model, v.nickname AS v_nickname
    FROM bookings b
    JOIN services s  ON s.service_id  = b.service_id
    LEFT JOIN payments p ON p.booking_id = b.booking_id
    LEFT JOIN vehicles v ON b.vehicle_id = v.vehicle_id
    WHERE b.customer_id = ?
    ORDER BY b.booking_date DESC, b.booking_time DESC
");
$stmt->execute([$uid]);
$bookings = $stmt->fetchAll();

$total     = count($bookings);
$completed = count(array_filter($bookings, fn($b) => $b['status'] === 'completed'));
$spent     = array_sum(array_map(fn($b) => ($b['pay_status'] === 'successful') ? (float)$b['amount'] : 0, $bookings));
$services  = array_count_values(array_column($bookings, 'service_name'));
arsort($services);
$topService = array_key_first($services) ?: '—';

$name     = htmlspecialchars($_SESSION['full_name']);
$initials = strtoupper(substr($name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Service History — Autonova</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/assets/css/style.css">
<style>

*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg-primary);font-family:'DM Sans',sans-serif;color:var(--text-secondary);min-height:100vh}
nav{background:var(--bg-secondary);border-bottom:1px solid var(--border-subtle);padding:.9rem 1.8rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;position:sticky;top:0;z-index:100}
.brand{font-family:'Cormorant Garamond',serif;font-size:1.3rem;font-weight:300;color:var(--text-primary);letter-spacing:.1em;text-decoration:none}
.brand span{color:var(--accent)}
.nav-right{display:flex;align-items:center;gap:.8rem}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1.1rem;border-radius:5px;font-family:'DM Sans',sans-serif;font-size:.72rem;font-weight:500;letter-spacing:.12em;text-transform:uppercase;text-decoration:none;border:none;cursor:pointer;transition:all .2s}
.btn-outline{border:1px solid var(--border-medium);color:var(--text-muted);background:transparent}
.btn-outline:hover{border-color:rgba(201,168,76,.3);color:var(--accent)}
.btn-gold{background:linear-gradient(135deg,var(--accent),var(--accent));color:#0d1117}
.btn-gold:hover{opacity:.88}
.page{max-width:1000px;margin:0 auto;padding:2rem 1.5rem 4rem}
.page-title{font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:300;color:var(--text-primary);margin-bottom:.25rem}
.page-sub{font-size:.75rem;color:var(--text-muted);margin-bottom:2rem}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem}
.stat{background:var(--bg-secondary);border:1px solid var(--border-subtle);border-radius:10px;padding:1.2rem 1.4rem}
.stat-val{font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:300;color:var(--text-primary);line-height:1}
.stat-val.gold{color:var(--accent)}
.stat-lbl{font-size:.6rem;color:var(--text-muted);letter-spacing:.18em;text-transform:uppercase;margin-top:.35rem}
.filter-bar{display:flex;align-items:center;gap:.8rem;margin-bottom:1.2rem;flex-wrap:wrap}
.filter-select{background:var(--bg-secondary);border:1px solid var(--border-light);color:var(--text-secondary);font-family:'DM Sans',sans-serif;font-size:.78rem;padding:.55rem .9rem;border-radius:6px;outline:none;cursor:pointer}
.filter-select:focus{border-color:rgba(201,168,76,.4)}
.search-inp{background:var(--bg-secondary);border:1px solid var(--border-light);color:var(--text-primary);font-family:'DM Sans',sans-serif;font-size:.78rem;padding:.55rem .9rem;border-radius:6px;outline:none;width:200px}
.search-inp:focus{border-color:rgba(201,168,76,.4)}
.search-inp::placeholder{color:#3d4657}
.table-container{background:var(--bg-secondary);border:1px solid var(--border-subtle);border-radius:10px;overflow:hidden}
table{width:100%;border-collapse:collapse}
th{font-size:.58rem;color:var(--text-muted);letter-spacing:.18em;text-transform:uppercase;padding:.8rem 1.1rem;text-align:left;border-bottom:1px solid var(--border-subtle);white-space:nowrap}
td{padding:.9rem 1.1rem;font-size:.82rem;border-bottom:1px solid var(--border-subtle);vertical-align:top}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(255,255,255,.015)}
.badge{display:inline-block;padding:.25rem .65rem;border-radius:20px;font-size:.62rem;font-weight:500;letter-spacing:.08em;text-transform:capitalize}
.badge-pending{background:rgba(243,156,18,.1);color:#f39c12}
.badge-confirmed{background:rgba(59,130,246,.1);color:#93c5fd}
.badge-in_progress{background:rgba(147,51,234,.1);color:#c4b5fd}
.badge-completed{background:rgba(46,204,113,.1);color:#2ecc71}
.badge-cancelled{background:rgba(231,76,60,.1);color:#e74c3c}
.badge-successful{background:rgba(46,204,113,.1);color:#2ecc71}
.badge-failed{background:rgba(231,76,60,.1);color:#e74c3c}
.badge-refunded{background:rgba(155,89,182,.1);color:#bb8fce}
.svc-name{color:var(--text-primary);font-weight:400}
.svc-date{font-size:.7rem;color:var(--text-muted);margin-top:.15rem}
.amount{color:var(--accent)}
.empty{text-align:center;padding:4rem 2rem;color:var(--text-muted);font-size:.85rem}
.bar-chart{display:flex;flex-direction:column;gap:.5rem;margin-top:1.2rem}
.bar-row{display:flex;align-items:center;gap:.7rem}
.bar-label{font-size:.72rem;color:var(--text-muted);width:170px;flex-shrink:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.bar-track{flex:1;height:7px;background:var(--border-subtle);border-radius:4px;overflow:hidden}
.bar-fill{height:100%;background:linear-gradient(90deg,var(--accent),var(--accent));border-radius:4px;transition:width .6s ease}
.bar-count{font-size:.7rem;color:var(--text-muted);width:20px;text-align:right;flex-shrink:0}
.section-card{background:var(--bg-secondary);border:1px solid var(--border-subtle);border-radius:10px;padding:1.4rem 1.5rem;margin-bottom:1.2rem}
.section-card-title{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:300;color:var(--text-primary);margin-bottom:.3rem}
.section-card-sub{font-size:.68rem;color:var(--text-muted);margin-bottom:1rem}
@media(max-width:700px){.stats{grid-template-columns:1fr 1fr}.filter-bar{flex-direction:column;align-items:stretch}.search-inp{width:100%}th:nth-child(4),td:nth-child(4),th:nth-child(5),td:nth-child(5){display:none}}
@media(max-width:480px){.stats{grid-template-columns:1fr}}
</style>
</head>
<body>

<nav>
  <a href="dashboard.php" class="brand">AUTO<span>NOVA</span></a>
  <div class="nav-right">
    <a href="dashboard.php" class="btn btn-outline">← Dashboard</a>
    <a href="dashboard.php?section=book" class="btn btn-gold">+ Book Service</a>
  </div>
</nav>

<div class="page">
  <h1 class="page-title">Service History</h1>
  <p class="page-sub">Your complete record of services booked with Autonova.</p>

  <div class="stats">
    <div class="stat">
      <div class="stat-val"><?= $total ?></div>
      <div class="stat-lbl">Total Bookings</div>
    </div>
    <div class="stat">
      <div class="stat-val" style="color:var(--success)"><?= $completed ?></div>
      <div class="stat-lbl">Completed</div>
    </div>
    <div class="stat">
      <div class="stat-val gold">$<?= number_format($spent, 0) ?></div>
      <div class="stat-lbl">Total Spent</div>
    </div>
    <div class="stat">
      <div class="stat-val" style="font-size:1.1rem;padding-top:.45rem"><?= htmlspecialchars($topService) ?></div>
      <div class="stat-lbl">Top Service</div>
    </div>
  </div>

  <?php if (!empty($services) && count($services) > 1): ?>
  <div class="section-card" style="margin-bottom:1.5rem">
    <div class="section-card-title">Services Breakdown</div>
    <div class="section-card-sub">How many times you've booked each service</div>
    <div class="bar-chart">
      <?php $maxCount = max($services); foreach (array_slice($services, 0, 6, true) as $svc => $cnt): ?>
      <div class="bar-row">
        <div class="bar-label" title="<?= htmlspecialchars($svc) ?>"><?= htmlspecialchars($svc) ?></div>
        <div class="bar-track">
          <div class="bar-fill" style="width:<?= round(($cnt / $maxCount) * 100) ?>%"></div>
        </div>
        <div class="bar-count"><?= $cnt ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="filter-bar">
    <input class="search-inp" type="text" id="histSearch" placeholder="Search service…" oninput="filterHistory()">
    <select class="filter-select" id="histStatus" onchange="filterHistory()">
      <option value="">All Statuses</option>
      <option value="pending">Pending</option>
      <option value="confirmed">Confirmed</option>
      <option value="in_progress">In Progress</option>
      <option value="completed">Completed</option>
      <option value="cancelled">Cancelled</option>
    </select>
    <select class="filter-select" id="histYear" onchange="filterHistory()">
      <option value="">All Years</option>
      <?php
        $years = array_unique(array_map(fn($b) => date('Y', strtotime($b['booking_date'])), $bookings));
        rsort($years);
        foreach ($years as $yr) echo "<option value='$yr'>$yr</option>";
      ?>
    </select>
    <span id="histCount" style="font-size:.72rem;color:var(--text-muted);margin-left:.3rem"></span>
  </div>

  <div class="table-container">
    <?php if (empty($bookings)): ?>
      <div class="empty">
        <div style="font-size:2.5rem;margin-bottom:.8rem">🔧</div>
        No services booked yet.<br><br>
        <a href="dashboard.php?section=book" class="btn btn-gold">Book Your First Service</a>
      </div>
    <?php else: ?>
    <table id="histTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Service</th>
          <th>Date</th>
          <th>Booking Status</th>
          <th>Payment</th>
          <th>Amount</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bookings as $b):
          $bDate  = date('M j, Y', strtotime($b['booking_date']));
          [$h, $m] = explode(':', $b['booking_time']);
          $h = (int)$h; $ampm = $h >= 12 ? 'PM' : 'AM'; $h12 = $h%12 ?: 12;
          $timeStr = "{$h12}:{$m} {$ampm}";
          $payStatus = $b['pay_status'] ?? 'pending';
        ?>
        <tr data-service="<?= strtolower(htmlspecialchars($b['service_name'])) ?>"
            data-status="<?= $b['status'] ?>"
            data-year="<?= date('Y', strtotime($b['booking_date'])) ?>">
          <td style="color:var(--text-muted);font-size:.7rem">#<?= $b['booking_id'] ?></td>
          <td>
            <div class="svc-name"><?= htmlspecialchars($b['service_name']) ?></div>
            <div class="svc-date">~<?= (int)$b['duration_min'] ?> min</div>
            <?php if (!empty($b['v_make'])): ?>
            <div style="font-size:.62rem;color:var(--text-muted);margin-top:.15rem">🚗 <?= htmlspecialchars($b['v_year'].' '.$b['v_make'].' '.$b['v_model'].(!empty($b['v_nickname']) ? ' &quot;'.$b['v_nickname'].'&quot;' : '')) ?></div>
            <?php endif; ?>
          </td>
          <td>
            <div><?= $bDate ?></div>
            <div style="font-size:.7rem;color:var(--text-muted)"><?= $timeStr ?></div>
          </td>
          <td><span class="badge badge-<?= $b['status'] ?>"><?= str_replace('_', ' ', $b['status']) ?></span></td>
          <td><span class="badge badge-<?= $payStatus ?>"><?= $payStatus ?></span></td>
          <td class="amount">
            <?= $b['amount'] ? '$' . number_format((float)$b['amount'], 2) : '—' ?>
          </td>
          <td>
            <?php if ($payStatus === 'successful'): ?>
              <a href="invoice.php?booking_id=<?= $b['booking_id'] ?>" class="btn btn-outline" style="font-size:.62rem;padding:.3rem .7rem">🧾 Invoice</a>
            <?php elseif ($payStatus === 'pending' && $b['status'] !== 'cancelled'): ?>
              <a href="payment.php?booking_id=<?= $b['booking_id'] ?>" class="btn btn-gold" style="font-size:.62rem;padding:.3rem .7rem">Pay</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>

<script>
function filterHistory() {
  const q      = document.getElementById('histSearch').value.toLowerCase();
  const status = document.getElementById('histStatus').value;
  const year   = document.getElementById('histYear').value;
  const rows   = document.querySelectorAll('#histTable tbody tr');
  let vis = 0;
  rows.forEach(r => {
    const ok = (!q      || r.dataset.service.includes(q))
            && (!status || r.dataset.status  === status)
            && (!year   || r.dataset.year    === year);
    r.style.display = ok ? '' : 'none';
    if (ok) vis++;
  });
  document.getElementById('histCount').textContent = `${vis} record${vis !== 1 ? 's' : ''}`;
}
filterHistory();
</script>
<script src="../assets/js/theme.js"></script>
</body>
</html>
