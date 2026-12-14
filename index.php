<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'standard_login') {
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email AND role IN ("student", "staff") AND status = "active"');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && $user['password_hash'] && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['user_id'];
                logAudit($pdo, (int)$user['user_id'], 'LOGIN', 'users', (string)$user['user_id'], null, $user['role'], 'AUTH');
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Invalid student/staff credentials.';
        } elseif ($action === 'guest_enter') {
            $fullName = trim((string)($_POST['full_name'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $icLast4 = trim((string)($_POST['ic_last4'] ?? ''));

            if ($fullName === '' || $phone === '' || !preg_match('/^[0-9]{4}$/', $icLast4)) {
                throw new RuntimeException('Please enter your name, contact number, and exact 4-digit IC ending.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, phone, role, ic_last4, department_or_faculty)
                 VALUES (:name, :phone, "guest", :ic4, "Campus Visitor")'
            );
            $stmt->execute([
                ':name'  => $fullName,
                ':phone' => $phone,
                ':ic4'   => $icLast4,
            ]);

            $guestId = (int)$pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $guestId;
            logAudit($pdo, $guestId, 'GUEST_AUTH', 'users', (string)$guestId, null, 'guest', 'AUTH', 'IC last 4 verified');
            header('Location: dashboard.php');
            exit;
        } elseif ($action === 'admin_auth') {
            $mode = $_POST['admin_mode'] ?? 'login';
            $email = trim((string)($_POST['admin_email'] ?? ''));
            $password = (string)($_POST['admin_password'] ?? '');
            $keyCode = trim((string)($_POST['admin_key_code'] ?? ''));
            $fullName = trim((string)($_POST['admin_name'] ?? 'Campus Admin'));

            $pdo->beginTransaction();

            $keyStmt = $pdo->prepare(
                'SELECT * FROM admin_access_keys
                 WHERE is_active = 1
                   AND expires_at > NOW()
                   AND used_count < max_uses
                 ORDER BY key_id DESC FOR UPDATE'
            );
            $keyStmt->execute();
            $keys = $keyStmt->fetchAll();

            $matchedKey = null;
            foreach ($keys as $k) {
                if (($k['purpose'] === 'both' || $k['purpose'] === $mode) && password_verify($keyCode, $k['key_hash'])) {
                    $matchedKey = $k;
                    break;
                }
            }

            if (!$matchedKey) {
                logAudit($pdo, null, 'FAILED_ADMIN_KEY', 'admin_access_keys', '0', null, $mode, 'AUTH', 'Invalid or expired admin key code');
                $pdo->commit();
                throw new RuntimeException('Invalid, expired, or exhausted Admin Key Code.');
            }

            if ($mode === 'signup') {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                    $pdo->rollBack();
                    throw new RuntimeException('Valid email and password (min 8 chars) required for admin sign-up.');
                }
                $insAdmin = $pdo->prepare(
                    'INSERT INTO users (full_name, email, role, password_hash, department_or_faculty)
                     VALUES (:name, :email, "admin", :hash, "Parking Administration")'
                );
                $insAdmin->execute([
                    ':name'  => $fullName,
                    ':email' => $email,
                    ':hash'  => password_hash($password, PASSWORD_DEFAULT),
                ]);
                $adminId = (int)$pdo->lastInsertId();
            } else {
                $uStmt = $pdo->prepare('SELECT * FROM users WHERE email = :email AND role = "admin" AND status = "active"');
                $uStmt->execute([':email' => $email]);
                $adminRow = $uStmt->fetch();
                if (!$adminRow || !password_verify($password, $adminRow['password_hash'])) {
                    logAudit($pdo, $adminRow['user_id'] ?? null, 'FAILED_ADMIN_LOGIN', 'users', (string)($adminRow['user_id'] ?? 0), null, 'admin', 'AUTH');
                    $pdo->commit();
                    throw new RuntimeException('Invalid admin credentials.');
                }
                $adminId = (int)$adminRow['user_id'];
            }

            $pdo->prepare('UPDATE admin_access_keys SET used_count = used_count + 1 WHERE key_id = :kid')
                ->execute([':kid' => (int)$matchedKey['key_id']]);

            logAudit($pdo, $adminId, 'ADMIN_' . strtoupper($mode), 'users', (string)$adminId, null, 'admin', 'AUTH', 'Key ID ' . $matchedKey['key_id']);
            $pdo->commit();

            session_regenerate_id(true);
            $_SESSION['user_id'] = $adminId;
            header('Location: cctv_admin.php');
            exit;
        }
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Smart Campus Parking & Time-Limit System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="text-center mb-4">
    <h1 class="fw-bold">Smart Campus Parking & Time-Limit System</h1>
    <p class="text-muted">Role-Based Open Lot Selection • 1.5h Student Extension • CCTV Verification • Compound Settlement</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- Student / Staff Login -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Student & Staff Portal</h5>
          <form method="post">
            <input type="hidden" name="action" value="standard_login">
            <div class="mb-3">
              <label class="form-label">Campus Email</label>
              <input type="email" name="email" class="form-control" required placeholder="name@student.edu.my">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Guest Quick Entry -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Guest Quick Check-In</h5>
          <form method="post">
            <input type="hidden" name="action" value="guest_enter">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Contact Number</label>
              <input type="text" name="phone" class="form-control" required placeholder="01X-XXXXXXX">
            </div>
            <div class="mb-3">
              <label class="form-label">Last 4 Digits of IC</label>
              <input type="text" name="ic_last4" class="form-control" maxlength="4" pattern="[0-9]{4}" required placeholder="e.g. 4821">
            </div>
            <button type="submit" class="btn btn-success w-100">Continue as Guest</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Admin Key Code Sign-Up / Login -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100 border-dark">
        <div class="card-body">
          <h5 class="card-title">Admin Key Code Access</h5>
          <form method="post">
            <input type="hidden" name="action" value="admin_auth">
            <div class="mb-2">
              <label class="form-label">Mode</label>
              <select name="admin_mode" class="form-select">
                <option value="login">Admin Login</option>
                <option value="signup">Admin Sign-Up</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">Admin Name (Sign-Up)</label>
              <input type="text" name="admin_name" class="form-control" placeholder="Optional for login">
            </div>
            <div class="mb-2">
              <label class="form-label">Admin Email</label>
              <input type="email" name="admin_email" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Password</label>
              <input type="password" name="admin_password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Verified Admin Key Code</label>
              <input type="password" name="admin_key_code" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Verify Key & Enter</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>