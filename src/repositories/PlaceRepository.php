<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Place;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

final class PlaceRepository
{
    public function __construct(private PDO $database)
    {
    }

    /** @return list<Place> */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT id, name, district, address, created_at, updated_at
             FROM places
             ORDER BY name'
        );

        return array_map($this->mapRowToPlace(...), $statement->fetchAll());
    }

    public function find(int $id): ?Place
    {
        $statement = $this->database->prepare(
            'SELECT id, name, district, address, created_at, updated_at
             FROM places
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToPlace($row);
    }

    public function save(Place $place): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO places (name, district, address)
             VALUES (:name, :district, :address)
             RETURNING id'
        );
        $statement->execute([
            'name' => $place->getName(),
            'district' => $place->getDistrict(),
            'address' => $place->getAddress(),
        ]);

        $place->setId((int) $statement->fetchColumn());
    }

    public function update(Place $place): void
    {
        if ($place->getId() === null) {
            throw new InvalidArgumentException('Nie można zaktualizować lokalu bez id.');
        }

        $statement = $this->database->prepare(
            'UPDATE places
             SET name = :name,
                 district = :district,
                 address = :address,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $place->getId(),
            'name' => $place->getName(),
            'district' => $place->getDistrict(),
            'address' => $place->getAddress(),
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare('DELETE FROM places WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    /** @param array<string, mixed> $row */
    private function mapRowToPlace(array $row): Place
    {
        return new Place(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['district'],
            (string) $row['address'],
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}
