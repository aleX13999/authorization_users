<?php

session_start();

require_once '../init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$login || !$password) {
        $_SESSION['error'] = "Введите логин и пароль";
        header('Location: login.php');
        exit;
    }

    $pdo = \App\Application\PDO\PDOService::getConnection();

    $stmt = $pdo->prepare("SELECT id, login, password_hash FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];

        header('Location: /users');
    } else {
        $_SESSION['error'] = "Неверный логин или пароль";
        header('Location: /');
    }
} else {
    header('Location: /');
}

exit;
