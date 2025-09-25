<?php

function getUserRoles($pdo, $userId)
{
    $stmt = $pdo->prepare("SELECT r.name FROM roles r JOIN role_user ru ON r.id = ru.role_id WHERE ru.user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function userHasRole($pdo, $userId, $roleName): bool
{
    $roles = getUserRoles($pdo, $userId);
    return in_array($roleName, $roles);
}

session_start();

$pdo    = \App\Application\PDO\PDOService::getConnection();
$userId = $_SESSION['user_id'] ?? null;

if (!$userId || !userHasRole($pdo, $userId, 'admin')) {
    header('HTTP/1.1 403 Forbidden');
    exit('Access not allowed.');
}
