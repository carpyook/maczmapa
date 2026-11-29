<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private string $host;
    private int $port;
    private string $database;
    private string $username;
    private string $password;

    public function __construct()
    {
        // Dane połączenia pochodzą ze zmiennych środowiskowych (.env), nie z kodu.
        $this->host = self::env('DB_HOST', 'db');
        $this->port = (int) self::env('DB_PORT', '5432');
        $this->database = self::env('POSTGRES_DB');
        $this->username = self::env('POSTGRES_USER');
        $this->password = self::env('POSTGRES_PASSWORD');
    }

    public function connect(): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=prefer',
            $this->host,
            $this->port,
            $this->database,
        );

        try {
            return new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException('Nie udało się połączyć z bazą danych.', 0, $exception);
        }
    }

    private static function env(string $name, ?string $default = null): string
    {
        $value = getenv($name);

        if ($value === false || $value === '') {
            if ($default === null) {
                throw new RuntimeException('Brak zmiennej środowiskowej: ' . $name);
            }

            return $default;
        }

        return $value;
    }
}
