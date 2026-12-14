<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function logAudit(
    PDO $pdo,
    ?int $actorUserId,
    string $eventType,
    string $targetTable,
    string $targetId,
    ?string $oldValue,
    ?string $newValue,
    string $source = 'WEB_UI',
    ?string $reason = null
): void {
    $stmt = $pdo->prepare(
        'INSERT INTO audit_logs
            (actor_user_id, event_type, target_table, target_id, old_value, new_value, source, reason)
         VALUES
            (:actor, :event_type, :target_table, :target_id, :old_val, :new_val, :source, :reason)'
    );
    $stmt->execute([
        ':actor'        => $actorUserId,
        ':event_type'   => $eventType,
        ':target_table' => $targetTable,
        ':target_id'    => $targetId,
        ':old_val'      => $oldValue,
        ':new_val'      => $newValue,
        ':source'       => $source,
        ':reason'       => $reason,
    ]);
}

/**
 * Validates student extension eligibility:
 * - Must be student role
 * - Current time must be after (expires_at - 90 minutes) and before expires_at
 * - Total extension_minutes_used + requestedMinutes <= 90
 */
function canExtendStudentSession(array $session, int $requestedMinutes = 90): array
{
    if ($session['role'] !== 'student') {
        return [false, 'Only student sessions use the 1.5-hour student extension rule.'];
    }
    if ($session['status'] !== 'ACTIVE') {
        return [false, 'Session is no longer active.'];
    }
    if ($requestedMinutes <= 0 || $requestedMinutes > 90) {
        return [false, 'Student extension cannot exceed 90 minutes (1.5 hours).'];
    }
    if ((int)$session['extension_minutes_used'] + $requestedMinutes > 90) {
        return [false, 'Maximum 1.5-hour (90-minute) total extension limit reached for this session.'];
    }

    $now = time();
    $expiresTs = strtotime((string)$session['expires_at']);
    $windowStartTs = $expiresTs - (90 * 60);

    if ($now < $windowStartTs) {
        return [false, 'Extension is only allowed within 1.5 hours (90 minutes) before expiration.'];
    }
    if ($now >= $expiresTs) {
        return [false, 'Session has already expired; a compound applies instead of extension.'];
    }

    return [true, 'Eligible for extension.'];
}

/**
 * Calculates compound amount from overstay minutes and rate row.
 */
function calculateCompoundAmount(int $overstayMinutes, array $rate): float
{
    $grace = (int)($rate['grace_minutes'] ?? 15);
    $billableMinutes = max(0, $overstayMinutes - $grace);
    if ($billableMinutes <= 0) {
        return 0.00;
    }

    $baseFee = (float)$rate['base_fee'];
    $stepMinutes = max(1, (int)$rate['step_minutes']);
    $stepFee = (float)$rate['step_fee'];
    $steps = (int)ceil($billableMinutes / $stepMinutes);

    return round($baseFee + ($steps * $stepFee), 2);
}

/**
 * Generates or updates a compound record inside an active transaction when a session overstays.
 */
function syncOverstayCompound(PDO $pdo, array $session): ?array
{
    $nowTs = time();
    $expiresTs = strtotime((string)$session['expires_at']);
    if ($nowTs <= $expiresTs) {
        return null;
    }

    $overstayMinutes = (int)floor(($nowTs - $expiresTs) / 60);
    if ($overstayMinutes <= 0) {
        return null;
    }

    $rateStmt = $pdo->prepare(
        'SELECT * FROM compound_rates
         WHERE applies_to_role = :role
           AND effective_from <= NOW()
           AND (effective_to IS NULL OR effective_to >= NOW())
         ORDER BY rate_id DESC LIMIT 1'
    );
    $rateStmt->execute([':role' => $session['role']]);
    $rate = $rateStmt->fetch();
    if (!$rate) {
        $rate = ['base_fee' => 10.00, 'step_minutes' => 60, 'step_fee' => 5.00, 'grace_minutes' => 15];
    }

    if ($overstayMinutes <= (int)$rate['grace_minutes']) {
        return null;
    }

    $amountDue = calculateCompoundAmount($overstayMinutes, $rate);

    $checkStmt = $pdo->prepare('SELECT * FROM compounds WHERE session_id = :sid FOR UPDATE');
    $checkStmt->execute([':sid' => $session['session_id']]);
    $existing = $checkStmt->fetch();

    if ($existing) {
        if ($existing['status'] === 'UNPAID') {
            $upd = $pdo->prepare(
                'UPDATE compounds SET overstay_minutes = :mins, amount_due = :amt WHERE compound_id = :cid'
            );
            $upd->execute([
                ':mins' => $overstayMinutes,
                ':amt'  => $amountDue,
                ':cid'  => $existing['compound_id'],
            ]);
        }
        $checkStmt->execute([':sid' => $session['session_id']]);
        return $checkStmt->fetch();
    }

    $ins = $pdo->prepare(
        'INSERT INTO compounds (session_id, overstay_minutes, amount_due, status)
         VALUES (:sid, :mins, :amt, "UNPAID")'
    );
    $ins->execute([
        ':sid'  => $session['session_id'],
        ':mins' => $overstayMinutes,
        ':amt'  => $amountDue,
    ]);

    $pdo->prepare('UPDATE parking_sessions SET status = "OVERSTAYED" WHERE session_id = :sid')
        ->execute([':sid' => $session['session_id']]);

    $checkStmt->execute([':sid' => $session['session_id']]);
    return $checkStmt->fetch();
}