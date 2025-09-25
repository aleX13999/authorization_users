<?php

session_start();

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);
?>

<?php
include_once __DIR__ . '/../layouts/header.php';
?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-10">
                <h2>Create user</h2>
                <form action="../actions/create_user.php" method="post" class="mt-4" novalidate>
                    <?php if (!empty($errors)): ?>
                        <?php foreach ($errors as $error): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="login" class="form-label">Login</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($old['login'] ?? '') ?>"
                               id="login" name="login" required maxlength="50">
                        <div class="invalid-feedback">
                            Пожалуйста, заполните это поле.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control"
                               value="<?= htmlspecialchars($old['password'] ?? '') ?>" id="password" name="password"
                               required
                               minlength="6"/>
                    </div>

                    <div class="mb-3">
                        <label for="first_name" class="form-label">Name</label>
                        <input type="text" class="form-control"
                               value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" id="first_name"
                               name="first_name" required
                               maxlength="50"/>
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">Lastname</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($old['last_name'] ?? '') ?>"
                               id="last_name" name="last_name" required
                               maxlength="50"/>
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="" selected disabled>Choose a gender</option>
                            <option value="male" <?= htmlspecialchars($old['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= htmlspecialchars($old['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                            <option value="other" <?= htmlspecialchars($old['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Birthday</label>
                        <input type="date" class="form-control"
                               value="<?= htmlspecialchars($old['birth_date'] ?? '') ?>" id="birth_date"
                               name="birth_date"/ required>
                    </div>

                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>

<?php
include_once __DIR__ . '/../layouts/footer.php';
?>