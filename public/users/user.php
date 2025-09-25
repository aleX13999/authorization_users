<?php

use App\Application\PDO\PDOService;

// Подключаем базу и получаем данные пользователя по ID
$pdo = PDOService::getConnection();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User with id {$_GET['id']} not found";
    exit;
}
?>

<?php
include_once __DIR__ . '/../layouts/header.php';
?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-10">
                <div class="title">
                    <h2>Edit user: <?= htmlspecialchars($user['login']) ?></h2>

                    <button type="button" id="editBtn" class="btn btn-secondary active">
                        <i class="bi bi-pencil"></i>
                    </button>
                </div>

                <form method="post" id="userForm" action="../actions/update_user.php">
                    <div class="mb-3">
                        <label for="first_name" class="form-label">Name</label>
                        <input type="text" id="first_name" name="first_name"
                               class="form-control" value="<?= htmlspecialchars($user['first_name']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Lastname</label>
                        <input type="text" id="last_name" name="last_name"
                               class="form-control" value="<?= htmlspecialchars($user['last_name']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select id="gender" name="gender" class="form-select" disabled>
                            <option value="male" <?= $user['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= $user['gender'] === 'female' ? 'selected' : '' ?>>Female
                            </option>
                            <option value="other" <?= $user['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Birthday</label>
                        <input type="date" id="birth_date" name="birth_date"
                               class="form-control" value="<?= $user['birth_date'] ?>" disabled>
                    </div>
                    <div class="mb-3" style="display: none">
                        <label for="id"></label>
                        <input type="text" id="id" name="id" value="<?= $user['id'] ?>" disabled>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" id="updateBtn" class="btn btn-primary" style="align-self: end;" disabled>
                            Обновить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../js/profileEdit.js"></script>

<?php
include_once __DIR__ . '/../layouts/footer.php';
?>