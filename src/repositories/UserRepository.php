<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use DomainException;
use PDO;
use PDOException;

final class UserRepository
{
    private const UNIQUE_VIOLATION = '23505';

    public function __construct(private PDO $database)
    {
    }

    public function findByEmail(string $email): ?User
    {
        $statement = $this->database->prepare(
            'SELECT id, name, email, password_hash, role
             FROM users
             WHERE LOWER(email) = LOWER(:email)
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);

        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToUser($row);
    }

    /** @throws DomainException gdy konto z tym adresem już istnieje */
    public function save(User $user): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, :role)
             RETURNING id'
        );

        try {
            $statement->execute([
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'password_hash' => $user->getPasswordHash(),
                'role' => $user->getRole(),
            ]);
        } catch (PDOException $exception) {
            // Unikalny indeks łapie też dwie równoległe rejestracje tego samego adresu.
            if ($exception->getCode() === self::UNIQUE_VIOLATION) {
                throw new DomainException('Konto dla tego adresu już istnieje.', 0, $exception);
            }

            throw $exception;
        }

        $user->setId((int) $statement->fetchColumn());
    }

    /** @param array<string, mixed> $row */
    private function mapRowToUser(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['password_hash'],
            (string) $row['role'],
        );
    }
}
