<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$user = requireAuth($pdo);
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied: Admin role required.');
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $action = $_POST['action'] ?? '';

        if ($action === 'set_lot_state') {
            $lotId = (int)($_POST['lot_id'] ?? 0);
            $newState = $_POST['current_state'] ?? 'AVAILABLE';
            $reason = trim((string)($_POST['reason'] ?? 'CCTV manual verification'));

            $allowedStates = ['AVAILABLE', 'OCCUPIED', 'PENDING_CLEAR', 'OUT_OF_SERVICE'];
            if (!in_array($newState, $allowedStates, true)) {
                throw new RuntimeException('Invalid lot status.');
            }

            $lStmt = $pdo->prepare('SELECT * FROM parking_lots WHERE lot_id = :lid FOR UPDATE');
            $lStmt->execute([':lid' => $lotId]);
            $lot = $lStmt->fetch();
            if (!$lot) {
                throw new RuntimeException('Lot not found.');
            }

            $verifiedEmpty = ($newState === 'AVAILABLE') ? 1 : 0;

            $pdo->prepare(
                'UPDATE parking_lots
                 SET current_state = :st,
                     cctv_verified_empty = :ver,
                     last_status_updated_by = :uid,
                     last_status_updated_at = NOW()
                 WHERE lot_id = :lid'
            )->execute([
                ':st'  => $newState,
                ':ver' => $verifiedEmpty,
                ':uid' => (int)$user['user_id'],
                ':lid' => $lotId,
            ]);

            logAudit(
                $pdo,
                (int)$user['user_id'],
                'CCTV_LOT_STATUS',
                'parking_lots',
                (string)$lotId,
                $lot['current_state'],
                $newState,
                'CCTV_PANEL',
                $reason
            );

            $msg = 'Lot ' . $lot['lot_number'] . ' updated to ' . $newState . ' via CCTV panel.';
        } elseif ($action === 'update_rate') {
            $rateId = (int)($_POST['rate_id'] ?? 0);
            $baseFee = (float)($_POST['base_fee'] ?? 10.00);
            $stepFee = (float)($_POST['step_fee'] ?? 5.00);
            $stepMins = max(5, (int)($_POST['step_minutes'] ?? 60));
            $graceMins = max(0, (int)($_POST['grace_minutes'] ?? 15));

            $pdo->prepare(
                'UPDATE compound_rates
                 SET base_fee = :bf, step_fee = :sf, step_minutes = :sm, grace_minutes = :gm
                 WHERE rate_id = :rid'
            )->execute([
                ':bf'  => $baseFee,
                ':sf'  => $stepFee,
                ':sm'  => $stepMins,
                ':gm'  => $graceMins,
                ':rid' => $rateId,
            ]);

            logAudit($pdo, (int)$user['user_id'], 'UPDATE_COMPOUND_RATE', 'compound_rates', (string)$rateId, null, "base={$baseFee},step={$stepFee}", 'WEB_UI');
            $msg = 'Compound rate updated.';
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $err = $e->getMessage();
    }
}

$lots = $pdo->query(
    'SELECT l.*, z.zone_code
     FROM parking_lots l
     JOIN parking_zones z ON z.zone_id = l.zone_id
     ORDER BY l.lot_id'
)->fetchAll();

$rates = $pdo->query('SELECT * FROM compound_rates ORDER BY rate_id')->fetchAll();
$auditLogs = $pdo->query('SELECT * FROM audit_logs ORDER BY log_id DESC LIMIT 30')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CCTV Admin Lot Monitoring</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="cctv_admin.php">CCTV Admin Monitoring & Control</a>
    <div class="d-flex gap-2">
      <a href="dashboard.php" class="btn btn-sm btn-outline-light">User Map View</a>
      <a href="export_pdf.php" target="_blank" class="btn btn-sm btn-info">Export PDF Report</a>
      <a href="map_action.php?action=logout" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container pb-5">
  <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h5 class="card-title">Live CCTV Lot Emptiness & Status Controls</h5>
      <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle">
          <thead>
            <tr>
              <th>Lot</th>
              <th>Zone</th>
              <th>Current State</th>
              <th>CCTV Empty Verified</th>
              <th>Manual Adjustment</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lots as $l): ?>
              <tr>
                <td><strong><?= e($l['lot_number']) ?></strong></td>
                <td><?= e($l['zone_code']) ?></td>
                <td><span class="badge bg-secondary"><?= e($l['current_state']) ?></span></td>
                <td><?= (int)$l['cctv_verified_empty'] === 1 ? 'Yes' : 'No' ?></td>
                <td>
                  <form method="post" class="d-flex gap-1">
                    <input type="hidden" name="action" value="set_lot_state">
                    <input type="hidden" name="lot_id" value="<?= (int)$l['lot_id'] ?>">
                    <select name="current_state" class="form-select form-select-sm">
                      <?php foreach (['AVAILABLE', 'OCCUPIED', 'PENDING_CLEAR', 'OUT_OF_SERVICE'] as $st): ?>
                        <option value="<?= $st ?>" <?= $l['current_state'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                      <?php endforeach; ?>
                    </select>
                    <input type="text" name="reason" class="form-control form-control-sm" placeholder="CCTV note">
                    <button class="btn btn-sm btn-primary">Apply</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Compound Rates -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h5 class="card-title">Compound Rate Configuration</h5>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>Role</th>
              <th>Base Fee (RM)</th>
              <th>Step Fee (RM)</th>
              <th>Step Mins</th>
              <th>Grace Mins</th>
              <th>Save</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rates as $r): ?>
              <tr>
                <form method="post">
                  <input type="hidden" name="action" value="update_rate">
                  <input type="hidden" name="rate_id" value="<?= (int)$r['rate_id'] ?>">
                  <td><strong><?= e(strtoupper($r['applies_to_role'])) ?></strong></td>
                  <td><input type="number" step="0.50" name="base_fee" value="<?= e((string)$r['base_fee']) ?>" class="form-control form-control-sm"></td>
                  <td><input type="number" step="0.50" name="step_fee" value="<?= e((string)$r['step_fee']) ?>" class="form-control form-control-sm"></td>
                  <td><input type="number" name="step_minutes" value="<?= (int)$r['step_minutes'] ?>" class="form-control form-control-sm"></td>
                  <td><input type="number" name="grace_minutes" value="<?= (int)$r['grace_minutes'] ?>" class="form-control form-control-sm"></td>
                  <td><button class="btn btn-sm btn-dark">Update</button></td>
                </form>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Append-Only Audit Log -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Recent Audit & CCTV Verification Log</h5>
      <div class="table-responsive">
        <table class="table table-sm table-striped">
          <thead>
            <tr>
              <th>Time</th>
              <th>Event</th>
              <th>Target</th>
              <th>Old -> New</th>
              <th>Source / Reason</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($auditLogs as $log): ?>
              <tr>
                <td class="small"><?= e($log['created_at']) ?></td>
                <td><?= e($log['event_type']) ?></td>
                <td><?= e($log['target_table']) ?> #<?= e($log['target_id']) ?></td>
                <td><?= e($log['old_value']) ?> -> <?= e($log['new_value']) ?></td>
                <td class="small"><?= e($log['source']) ?> — <?= e($log['reason']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>