<?php

require_once '../init.php';

use App\Application\User\Service\UserCreateService;

session_start();

function cleanInput($data): string
{
    return htmlspecialchars(trim($data));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login     = cleanInput($_POST['login'] ?? '');
    $password  = $_POST['password'] ?? '';
    $firstName = cleanInput($_POST['first_name'] ?? '');
    $lastName  = cleanInput($_POST['last_name'] ?? '');
    $gender    = $_POST['gender'] ?? 'other';
    $birthDate = $_POST['birth_date'] ?? null;

    $errors = [];

    if (!in_array($gender, ['male', 'female', 'other'])) {
        $gender = 'other';
    }

    if ($birthDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthDate)) {
        $birthDate = null;
    }

    $data = [
        'login'      => $login,
        'password'   => $password,
        'first_name' => $firstName,
        'last_name'  => $lastName,
        'gender'     => $gender,
        'birth_date' => $birthDate,
    ];

    try {
        $createService = new UserCreateService();
        $createService->create($data);

        header('Location: /users');
        exit();
    } catch (Exception $exception) {
        $errors[] = $exception->getMessage();
    }

    if (count($errors) > 0) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old']    = $data;
        header('Location: /users/create');
        exit();
    }
} else {
    echo "Неверный метод запроса";
}