<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$user = requireAuth($pdo);

if ($user['role'] === 'admin') {
    $stmt = $pdo->query(
        'SELECT ps.*, u.full_name, u.role, l.lot_number, z.zone_code, c.amount_due, c.status AS compound_status
         FROM parking_sessions ps
         JOIN users u ON u.user_id = ps.user_id
         JOIN parking_lots l ON l.lot_id = ps.lot_id
         JOIN parking_zones z ON z.zone_id = l.zone_id
         LEFT JOIN compounds c ON c.session_id = ps.session_id
         ORDER BY ps.check_in_at DESC'
    );
    $rows = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT ps.*, u.full_name, u.role, l.lot_number, z.zone_code, c.amount_due, c.status AS compound_status
         FROM parking_sessions ps
         JOIN users u ON u.user_id = ps.user_id
         JOIN parking_lots l ON l.lot_id = ps.lot_id
         JOIN parking_zones z ON z.zone_id = l.zone_id
         LEFT JOIN compounds c ON c.session_id = ps.session_id
         WHERE ps.user_id = :uid
         ORDER BY ps.check_in_at DESC'
    );
    $stmt->execute([':uid' => (int)$user['user_id']]);
    $rows = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Parking Records Export</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print { .no-print { display: none; } }
  </style>
</head>
<body class="p-4">
  <div class="no-print mb-3">
    <button onclick="window.print()" class="btn btn-primary">Save / Print as PDF</button>
  </div>
  <h3>Smart Campus Parking — Session & Compound Report</h3>
  <p class="text-muted">Generated: <?= e(date('Y-m-d H:i:s')) ?> | Requested by: <?= e($user['full_name']) ?></p>

  <table class="table table-bordered table-sm">
    <thead>
      <tr>
        <th>ID</th>
        <th>User</th>
        <th>Role</th>
        <th>Lot</th>
        <th>Zone</th>
        <th>Check-In</th>
        <th>Expires</th>
        <th>Status</th>
        <th>Compound</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['session_id'] ?></td>
          <td><?= e($r['full_name']) ?></td>
          <td><?= e($r['role']) ?></td>
          <td><?= e($r['lot_number']) ?></td>
          <td><?= e($r['zone_code']) ?></td>
          <td><?= e($r['check_in_at']) ?></td>
          <td><?= e($r['expires_at']) ?></td>
          <td><?= e($r['status']) ?></td>
          <td><?= !empty($r['amount_due']) ? 'RM ' . number_format((float)$r['amount_due'], 2) . ' (' . e($r['compound_status']) . ')' : 'None' ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>