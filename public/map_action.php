<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

$user = requireAuth($pdo);
$userId = (int)$user['user_id'];
$action = $_POST['action'] ?? '';

try {
    $pdo->beginTransaction();

    if ($action === 'check_in') {
        $lotId = (int)($_POST['lot_id'] ?? 0);

        // Ensure user has no active session
        $activeUserStmt = $pdo->prepare(
            'SELECT session_id FROM parking_sessions
             WHERE user_id = :uid AND status IN ("ACTIVE", "OVERSTAYED") AND check_out_at IS NULL FOR UPDATE'
        );
        $activeUserStmt->execute([':uid' => $userId]);
        if ($activeUserStmt->fetch()) {
            throw new RuntimeException('You already have an active parking session.');
        }

        // Lock target lot and verify role + availability + CCTV empty confirmation
        $lotStmt = $pdo->prepare(
            'SELECT l.*, z.allowed_role, z.max_duration_minutes
             FROM parking_lots l
             JOIN parking_zones z ON z.zone_id = l.zone_id
             WHERE l.lot_id = :lid FOR UPDATE'
        );
        $lotStmt->execute([':lid' => $lotId]);
        $lot = $lotStmt->fetch();

        if (!$lot) {
            throw new RuntimeException('Selected parking lot does not exist.');
        }
        if ($user['role'] !== 'admin' && $lot['allowed_role'] !== $user['role']) {
            throw new RuntimeException('This lot is restricted to ' . strtoupper($lot['allowed_role']) . ' users.');
        }
        if ($lot['current_state'] !== 'AVAILABLE' || (int)$lot['cctv_verified_empty'] !== 1) {
            throw new RuntimeException('Lot ' . $lot['lot_number'] . ' is not available or awaiting CCTV empty confirmation.');
        }

        $expiresAt = date('Y-m-d H:i:s', time() + ((int)$lot['max_duration_minutes'] * 60));

        $ins = $pdo->prepare(
            'INSERT INTO parking_sessions (lot_id, user_id, check_in_at, expires_at, status)
             VALUES (:lid, :uid, NOW(), :exp, "ACTIVE")'
        );
        $ins->execute([
            ':lid' => $lotId,
            ':uid' => $userId,
            ':exp' => $expiresAt,
        ]);

        $pdo->prepare(
            'UPDATE parking_lots
             SET current_state = "OCCUPIED", cctv_verified_empty = 0,
                 last_status_updated_by = :uid, last_status_updated_at = NOW()
             WHERE lot_id = :lid'
        )->execute([':uid' => $userId, ':lid' => $lotId]);

        logAudit($pdo, $userId, 'CHECK_IN', 'parking_lots', (string)$lotId, 'AVAILABLE', 'OCCUPIED', 'WEB_UI', 'Lot ' . $lot['lot_number']);
        $_SESSION['flash_success'] = 'Checked into lot ' . $lot['lot_number'] . ' until ' . $expiresAt . '.';
    } elseif ($action === 'extend_student') {
        $sessionId = (int)($_POST['session_id'] ?? 0);
        $reqMinutes = (int)($_POST['minutes'] ?? 90);

        $sStmt = $pdo->prepare(
            'SELECT ps.*, u.role
             FROM parking_sessions ps
             JOIN users u ON u.user_id = ps.user_id
             WHERE ps.session_id = :sid AND ps.user_id = :uid AND ps.check_out_at IS NULL FOR UPDATE'
        );
        $sStmt->execute([':sid' => $sessionId, ':uid' => $userId]);
        $session = $sStmt->fetch();

        if (!$session) {
            throw new RuntimeException('Active session not found.');
        }

        [$ok, $msg] = canExtendStudentSession($session, $reqMinutes);
        if (!$ok) {
            throw new RuntimeException($msg);
        }

        $newExpires = date('Y-m-d H:i:s', strtotime((string)$session['expires_at']) + ($reqMinutes * 60));
        $upd = $pdo->prepare(
            'UPDATE parking_sessions
             SET expires_at = :exp,
                 extension_minutes_used = extension_minutes_used + :mins,
                 extension_count = extension_count + 1
             WHERE session_id = :sid'
        );
        $upd->execute([
            ':exp'  => $newExpires,
            ':mins' => $reqMinutes,
            ':sid'  => $sessionId,
        ]);

        logAudit($pdo, $userId, 'STUDENT_EXTEND', 'parking_sessions', (string)$sessionId, $session['expires_at'], $newExpires, 'WEB_UI', "+{$reqMinutes} mins");
        $_SESSION['flash_success'] = "Extended by {$reqMinutes} minutes. New expiry: {$newExpires}.";
    } elseif ($action === 'check_out') {
        $sessionId = (int)($_POST['session_id'] ?? 0);

        $sStmt = $pdo->prepare(
            'SELECT ps.*, u.role, l.lot_number
             FROM parking_sessions ps
             JOIN users u ON u.user_id = ps.user_id
             JOIN parking_lots l ON l.lot_id = ps.lot_id
             WHERE ps.session_id = :sid AND ps.user_id = :uid AND ps.check_out_at IS NULL FOR UPDATE'
        );
        $sStmt->execute([':sid' => $sessionId, ':uid' => $userId]);
        $session = $sStmt->fetch();

        if (!$session) {
            throw new RuntimeException('Active session not found.');
        }

        $compound = syncOverstayCompound($pdo, $session);
        if ($compound && $compound['status'] === 'UNPAID') {
            throw new RuntimeException('Please settle your unpaid compound (RM ' . number_format((float)$compound['amount_due'], 2) . ') before completing check-out.');
        }

        $pdo->prepare('UPDATE parking_sessions SET check_out_at = NOW(), status = "COMPLETED" WHERE session_id = :sid')
            ->execute([':sid' => $sessionId]);

        // Set lot to PENDING_CLEAR until admin confirms emptiness via CCTV
        $pdo->prepare(
            'UPDATE parking_lots
             SET current_state = "PENDING_CLEAR", cctv_verified_empty = 0,
                 last_status_updated_by = :uid, last_status_updated_at = NOW()
             WHERE lot_id = :lid'
        )->execute([':uid' => $userId, ':lid' => (int)$session['lot_id']]);

        logAudit($pdo, $userId, 'CHECK_OUT', 'parking_lots', (string)$session['lot_id'], 'OCCUPIED', 'PENDING_CLEAR', 'WEB_UI', 'Awaiting CCTV confirmation');
        $_SESSION['flash_success'] = 'Checked out of lot ' . $session['lot_number'] . '. Lot set to PENDING_CLEAR for CCTV verification.';
    } elseif ($action === 'pay_compound') {
        $compoundId = (int)($_POST['compound_id'] ?? 0);
        $cStmt = $pdo->prepare(
            'SELECT c.*, ps.user_id
             FROM compounds c
             JOIN parking_sessions ps ON ps.session_id = c.session_id
             WHERE c.compound_id = :cid AND ps.user_id = :uid FOR UPDATE'
        );
        $cStmt->execute([':cid' => $compoundId, ':uid' => $userId]);
        $comp = $cStmt->fetch();

        if (!$comp || $comp['status'] !== 'UNPAID') {
            throw new RuntimeException('Unpaid compound not found.');
        }

        $ref = 'CMP-' . date('YmdHis') . '-' . $compoundId;
        $pdo->prepare(
            'UPDATE compounds SET status = "PAID", payment_ref = :ref, paid_at = NOW() WHERE compound_id = :cid'
        )->execute([':ref' => $ref, ':cid' => $compoundId]);

        logAudit($pdo, $userId, 'PAY_COMPOUND', 'compounds', (string)$compoundId, 'UNPAID', 'PAID', 'WEB_UI', 'Ref: ' . $ref);
        $_SESSION['flash_success'] = 'Compound paid! Receipt Reference: ' . $ref;
    }

    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash_error'] = $ex->getMessage();
}

header('Location: dashboard.php');
exit;