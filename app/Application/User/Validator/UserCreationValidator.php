<?php

namespace App\Application\User\Validator;

use App\Application\PDO\PDOService;
use App\Application\User\Exception\ValidationException;

class UserCreationValidator
{
    /**
     * @throws ValidationException
     */
    public static function validate(array $data): bool
    {
        //
        if (empty($data['login']) || empty($data['password']) || empty($data['first_name']) || empty($data['last_name']) || empty($data['birth_date']) || empty($data['gender'])) {
            throw new ValidationException('Should not be empty values');
        }

        $pdo = PDOService::getConnection();

        //
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE login = ?");
        $stmt->execute([$data['login']]);
        if ($stmt->fetchColumn() > 0) {
            throw new ValidationException('Login already exists');
        }

        return true;
    }
}