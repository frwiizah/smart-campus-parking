<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentUser(PDO $pdo): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = :id AND status = "active"');
    $stmt->execute([':id' => (int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function requireAuth(PDO $pdo): array
{
    $user = currentUser($pdo);
    if (!$user) {
        header('Location: index.php');
        exit;
    }
    return $user;
}