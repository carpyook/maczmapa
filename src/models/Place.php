<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Place
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $district,
        private string $address,
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDistrict(): string
    {
        return $this->district;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
