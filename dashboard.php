<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$user = requireAuth($pdo);
$userId = (int)$user['user_id'];

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$searchLot = trim((string)($_GET['lot'] ?? ''));

// Fetch zones & lots
$zones = $pdo->query('SELECT * FROM v_live_zone_occupancy ORDER BY zone_id')->fetchAll();

$lotSql = 'SELECT l.*, z.zone_code, z.allowed_role, z.max_duration_minutes
           FROM parking_lots l
           JOIN parking_zones z ON z.zone_id = l.zone_id';
$params = [];
if ($searchLot !== '') {
    $lotSql .= ' WHERE l.lot_number LIKE :lot';
    $params[':lot'] = '%' . $searchLot . '%';
}
$lotSql .= ' ORDER BY l.lot_id';
$lotStmt = $pdo->prepare($lotSql);
$lotStmt->execute($params);
$lots = $lotStmt->fetchAll();

// Current active session for user
$actStmt = $pdo->prepare(
    'SELECT ps.*, l.lot_number, z.name AS zone_name, u.role
     FROM parking_sessions ps
     JOIN parking_lots l ON l.lot_id = ps.lot_id
     JOIN parking_zones z ON z.zone_id = l.zone_id
     JOIN users u ON u.user_id = ps.user_id
     WHERE ps.user_id = :uid AND ps.check_out_at IS NULL
     ORDER BY ps.session_id DESC LIMIT 1'
);
$actStmt->execute([':uid' => $userId]);
$activeSession = $actStmt->fetch();

$unpaidCompound = null;
$canExtend = false;
$extendMessage = '';

if ($activeSession) {
    $pdo->beginTransaction();
    $unpaidCompound = syncOverstayCompound($pdo, $activeSession);
    $pdo->commit();

    if ($user['role'] === 'student') {
        [$canExtend, $extendMessage] = canExtendStudentSession($activeSession, 90);
    }
}

// History
$histStmt = $pdo->prepare(
    'SELECT ps.*, l.lot_number, z.zone_code, c.amount_due, c.status AS compound_status, c.payment_ref
     FROM parking_sessions ps
     JOIN parking_lots l ON l.lot_id = ps.lot_id
     JOIN parking_zones z ON z.zone_id = l.zone_id
     LEFT JOIN compounds c ON c.session_id = ps.session_id
     WHERE ps.user_id = :uid
     ORDER BY ps.check_in_at DESC'
);
$histStmt->execute([':uid' => $userId]);
$history = $histStmt->fetchAll();

// Weekly peak-day stats (Mon-Sun)
$dayStats = $pdo->query('SELECT day_name, total_sessions FROM v_weekly_parking_day_stats ORDER BY sort_order')->fetchAll();
$dayLabels = array_column($dayStats, 'day_name');
$dayCounts = array_map('intval', array_column($dayStats, 'total_sessions'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Parking Dashboard - <?= e($user['full_name']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Smart Campus Parking</a>
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-info text-dark"><?= e(strtoupper($user['role'])) ?></span>
      <span class="text-white small"><?= e($user['full_name']) ?></span>
      <?php if ($user['role'] === 'admin'): ?>
        <a href="cctv_admin.php" class="btn btn-sm btn-warning">CCTV Admin Panel</a>
      <?php endif; ?>
      <a href="export_pdf.php" target="_blank" class="btn btn-sm btn-outline-light">Print / Export PDF</a>
      <a href="map_action.php?action=logout" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container pb-5">
  <?php if ($flashSuccess): ?>
    <div class="alert alert-success"><?= e($flashSuccess) ?></div>
  <?php endif; ?>
  <?php if ($flashError): ?>
    <div class="alert alert-danger"><?= e($flashError) ?></div>
  <?php endif; ?>

  <!-- Zone Occupancy Summary -->
  <div class="row g-3 mb-4">
    <?php foreach ($zones as $z): ?>
      <div class="col-md-3">
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="fw-bold"><?= e($z['zone_code']) ?> — <?= e($z['name']) ?></div>
            <div class="small text-muted">Role: <?= e(strtoupper($z['allowed_role'])) ?> | Max: <?= (int)$z['max_duration_minutes'] ?>m</div>
            <div class="mt-2">
              <span class="badge bg-success">Available: <?= (int)$z['available_lots'] ?></span>
              <span class="badge bg-danger">Occupied: <?= (int)$z['occupied_lots'] ?></span>
              <span class="badge bg-warning text-dark">Pending Clear: <?= (int)$z['pending_clear_lots'] ?></span>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Active Session & Compound Card -->
  <?php if ($activeSession): ?>
    <div class="card shadow-sm mb-4 border-primary">
      <div class="card-body">
        <h5 class="card-title">Active Session — Lot <?= e($activeSession['lot_number']) ?> (<?= e($activeSession['zone_name']) ?>)</h5>
        <p class="mb-2">
          Check-In: <strong><?= e($activeSession['check_in_at']) ?></strong> |
          Expires At: <strong id="expiryTime"><?= e($activeSession['expires_at']) ?></strong> |
          Countdown: <strong id="countdown" class="text-primary">--:--:--</strong>
        </p>

        <?php if ($user['role'] === 'student'): ?>
          <p class="small text-muted">Extension Used: <?= (int)$activeSession['extension_minutes_used'] ?> / 90 mins • <?= e($extendMessage) ?></p>
          <form method="post" action="map_action.php" class="d-inline">
            <input type="hidden" name="action" value="extend_student">
            <input type="hidden" name="session_id" value="<?= (int)$activeSession['session_id'] ?>">
            <input type="hidden" name="minutes" value="90">
            <button type="submit" class="btn btn-info" <?= $canExtend ? '' : 'disabled' ?>>Extend +1.5 Hours (90m)</button>
          </form>
        <?php endif; ?>

        <form method="post" action="map_action.php" class="d-inline ms-2">
          <input type="hidden" name="action" value="check_out">
          <input type="hidden" name="session_id" value="<?= (int)$activeSession['session_id'] ?>">
          <button type="submit" class="btn btn-outline-dark">Check Out</button>
        </form>

        <?php if ($unpaidCompound && $unpaidCompound['status'] === 'UNPAID'): ?>
          <div class="alert alert-warning mt-3 mb-0">
            <strong>Overstay Compound Due:</strong> RM <?= number_format((float)$unpaidCompound['amount_due'], 2) ?>
            (Overstay: <?= (int)$unpaidCompound['overstay_minutes'] ?> mins)
            <form method="post" action="map_action.php" class="d-inline ms-3">
              <input type="hidden" name="action" value="pay_compound">
              <input type="hidden" name="compound_id" value="<?= (int)$unpaidCompound['compound_id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Pay Compound Now</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Interactive Open-Parking Map -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title mb-0">Interactive Open-Parking Map (Click an Available Lot)</h5>
        <form method="get" class="d-flex gap-2">
          <input type="text" name="lot" value="<?= e($searchLot) ?>" class="form-control form-control-sm" placeholder="Filter lot e.g. L05">
          <button class="btn btn-sm btn-secondary">Filter</button>
        </form>
      </div>

      <div class="row g-2">
        <?php foreach ($lots as $lot): ?>
          <?php
            $isAvail = ($lot['current_state'] === 'AVAILABLE' && (int)$lot['cctv_verified_empty'] === 1);
            $roleAllowed = ($user['role'] === 'admin' || $lot['allowed_role'] === $user['role']);
            $canPark = (!$activeSession && $isAvail && $roleAllowed);

            $badgeClass = match ($lot['current_state']) {
                'AVAILABLE'      => $isAvail ? 'btn-outline-success' : 'btn-outline-warning',
                'OCCUPIED'       => 'btn-danger',
                'PENDING_CLEAR'  => 'btn-warning',
                'OUT_OF_SERVICE' => 'btn-secondary',
                default          => 'btn-light',
            };
          ?>
          <div class="col-6 col-sm-4 col-md-2">
            <form method="post" action="map_action.php">
              <input type="hidden" name="action" value="check_in">
              <input type="hidden" name="lot_id" value="<?= (int)$lot['lot_id'] ?>">
              <button type="submit" class="btn <?= $badgeClass ?> w-100 py-2" <?= $canPark ? '' : 'disabled' ?>>
                <div class="fw-bold"><?= e($lot['lot_number']) ?></div>
                <div class="small"><?= e($lot['zone_code']) ?></div>
                <div class="small"><?= e($lot['current_state']) ?></div>
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Peak-Day Graph + History -->
  <div class="row g-4">
    <div class="col-md-5">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Peak Parking Days (Mon–Sun)</h5>
          <canvas id="peakDayChart" height="220"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-7">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Parking History</h5>
          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
              <thead>
                <tr>
                  <th>Lot</th>
                  <th>Zone</th>
                  <th>Check-In</th>
                  <th>Status</th>
                  <th>Compound</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($history as $h): ?>
                  <tr>
                    <td><strong><?= e($h['lot_number']) ?></strong></td>
                    <td><?= e($h['zone_code']) ?></td>
                    <td class="small"><?= e($h['check_in_at']) ?></td>
                    <td><span class="badge bg-secondary"><?= e($h['status']) ?></span></td>
                    <td>
                      <?php if (!empty($h['amount_due'])): ?>
                        RM <?= number_format((float)$h['amount_due'], 2) ?> (<?= e($h['compound_status']) ?>)
                      <?php else: ?>
                        —
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const peakCtx = document.getElementById('peakDayChart');
new Chart(peakCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($dayLabels) ?>,
    datasets: [{
      label: 'Parking Sessions',
      data: <?= json_encode($dayCounts) ?>,
      borderWidth: 1
    }]
  },
  options: {
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});

<?php if ($activeSession): ?>
const expTarget = new Date("<?= e(str_replace(' ', 'T', $activeSession['expires_at'])) ?>").getTime();
const cdEl = document.getElementById('countdown');
setInterval(() => {
  const diff = expTarget - Date.now();
  if (diff <= 0) {
    cdEl.textContent = 'EXPIRED';
    cdEl.className = 'text-danger fw-bold';
    return;
  }
  const h = String(Math.floor(diff / 3600000)).padStart(2, '0');
  const m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
  const s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
  cdEl.textContent = `${h}:${m}:${s}`;
}, 1000);
<?php endif; ?>
</script>
</body>
</html>