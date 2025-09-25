<?php

use App\Application\PDO\PDOService;

require_once '../init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = intval($_POST['id'] ?? 0);
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $gender    = $_POST['gender'] ?? 'other';
    $birthDate = $_POST['birth_date'] ?? null;

    if ($id <= 0) {
        die("Неверный ID пользователя");
    }

    $pdo = PDOService::getConnection();

    $stmt = $pdo->prepare("UPDATE users SET first_name=:first_name, last_name=:last_name, gender=:gender, birth_date=:birth_date WHERE id=:id");
    $stmt->execute(
        [
            ':first_name' => $firstName,
            ':last_name'  => $lastName,
            ':gender'     => $gender,
            ':birth_date' => $birthDate,
            ':id'         => $id,
        ],
    );

    // После обновления редирект на страницу профиля пользователя
    header('Location: /users/' . $id);
    exit;
} else {
    echo "Неверный запрос";
}
