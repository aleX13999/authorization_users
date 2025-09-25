<?php

namespace App\Application\User\Service;

use App\Application\PDO\PDOService;
use App\Application\User\Exception\ValidationException;
use App\Application\User\Validator\UserCreationValidator;

class UserCreateService
{
    /**
     * @throws ValidationException
     */
    public function create(array $data): void
    {
        UserCreationValidator::validate($data);

        try {
            $pdo = PDOService::getConnection();

            $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users 
        (login, password_hash, first_name, last_name, gender, birth_date) 
        VALUES (:login, :password_hash, :first_name, :last_name, :gender, :birth_date)",
            );

            $stmt->execute(
                [
                    ':login'         => $data['login'],
                    ':password_hash' => $passwordHash,
                    ':first_name'    => $data['first_name'],
                    ':last_name'     => $data['last_name'],
                    ':gender'        => $data['gender'] ?? 'other',
                    ':birth_date'    => $data['birth_date'] ?? null,
                ],
            );
        } catch (\Exception $e) {
            throw new ValidationException($e->getMessage());
        }
    }
}