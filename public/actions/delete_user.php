<?php

use App\Application\PDO\PDOService;

require_once '../init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    if ($id > 0) {
        try {
            $pdo = PDOService::getConnection();

            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                header('Location: /users');
                exit;
            } else {
                echo "Ошибка при удалении пользователя.";
            }
        } catch (PDOException $e) {
            echo "Ошибка базы данных: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Неверный ID пользователя.";
    }
} else {
    echo "Неверный запрос.";
}
