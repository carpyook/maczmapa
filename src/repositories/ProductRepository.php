<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $database)
    {
    }

    /** @return list<Product> */
    public function findAll(): array
    {
        $statement = $this->database->query('SELECT id, name FROM products ORDER BY name');

        return array_map(
            static fn (array $row): Product => new Product((int) $row['id'], (string) $row['name']),
            $statement->fetchAll(),
        );
    }

    public function exists(int $id): bool
    {
        $statement = $this->database->prepare('SELECT 1 FROM products WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->fetchColumn() !== false;
    }
}
