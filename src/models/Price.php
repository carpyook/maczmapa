<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Price
{
    public function __construct(
        private int $placeId,
        private string $placeName,
        private string $district,
        private string $productName,
        private float $amount,
        private string $status,
        private DateTimeImmutable $reportedAt,
    ) {
    }

    public function getPlaceId(): int
    {
        return $this->placeId;
    }

    public function getPlaceName(): string
    {
        return $this->placeName;
    }

    public function getDistrict(): string
    {
        return $this->district;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getFormattedAmount(): string
    {
        return number_format($this->amount, 2, ',', ' ') . ' zł';
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getReportedAt(): DateTimeImmutable
    {
        return $this->reportedAt;
    }
}
