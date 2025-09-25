<?php

use App\Application\PDO\PDOService;

require_once __DIR__ . '/../check_admin.php';

$pdo   = PDOService::getConnection();
$stmt  = $pdo->query("SELECT id, login, first_name, last_name, gender, birth_date FROM users ORDER BY id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
include_once __DIR__ . '/../layouts/header.php';
?>

    <div class="container mt-5">
        <div class="title">
            <h2>Registered users</h2>
            <div>
                <a href="/users/create" class="btn btn-primary mb-3">Create user</a>
            </div>
        </div>
        <table id="usersTable" class="table table-striped table-hover mt-12 user-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>Name</th>
                <th>Lastname</th>
                <th>Gender</th>
                <th>Birthday</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['login']) ?></td>
                    <td><?= htmlspecialchars($user['first_name']) ?></td>
                    <td><?= htmlspecialchars($user['last_name']) ?></td>
                    <td><?= htmlspecialchars($user['gender']) ?></td>
                    <td><?= htmlspecialchars($user['birth_date']) ?></td>
                    <td>
                        <a href="users/<?= urlencode($user['id']) ?>"
                           class="btn btn-sm btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="../actions/delete_user.php" method="post" style="display:inline;"
                              onsubmit="return confirm('Delete user?');">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../js/table.js"></script>

<?php
include_once __DIR__ . '/../layouts/footer.php';
?>