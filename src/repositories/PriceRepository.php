<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Price;
use DateTimeImmutable;
use PDO;

final class PriceRepository
{
    // Aktualna cena = najnowsze zaakceptowane zgłoszenie dla pary lokal + produkt.
    private const CURRENT_PRICES_SQL =
        'SELECT DISTINCT ON (r.place_id, r.product_id)
                r.place_id, pl.name AS place_name, pl.district,
                pr.name AS product_name, r.price, r.status, r.created_at
         FROM price_reports r
         JOIN places pl ON pl.id = r.place_id
         JOIN products pr ON pr.id = r.product_id
         WHERE r.status = \'accepted\'';

    public function __construct(private PDO $database)
    {
    }

    /** @return list<Price> Najtańsze aktualne ceny danego produktu, od najniższej. */
    public function findRanking(string $productName): array
    {
        $statement = $this->database->prepare(
            'SELECT * FROM (' . self::CURRENT_PRICES_SQL . ' AND pr.name = :product
                ORDER BY r.place_id, r.product_id, r.created_at DESC
             ) AS current_prices
             ORDER BY price, place_name'
        );
        $statement->execute(['product' => $productName]);

        return array_map($this->mapRowToPrice(...), $statement->fetchAll());
    }

    /** @return list<Price> Aktualne ceny wszystkich produktów w lokalu. */
    public function findCurrentForPlace(int $placeId): array
    {
        $statement = $this->database->prepare(
            'SELECT * FROM (' . self::CURRENT_PRICES_SQL . ' AND r.place_id = :place_id
                ORDER BY r.place_id, r.product_id, r.created_at DESC
             ) AS current_prices
             ORDER BY product_name'
        );
        $statement->execute(['place_id' => $placeId]);

        return array_map($this->mapRowToPrice(...), $statement->fetchAll());
    }

    /** @param array<string, mixed> $row */
    private function mapRowToPrice(array $row): Price
    {
        return new Price(
            (int) $row['place_id'],
            (string) $row['place_name'],
            (string) $row['district'],
            (string) $row['product_name'],
            (float) $row['price'],
            (string) $row['status'],
            new DateTimeImmutable((string) $row['created_at']),
        );
    }
}
