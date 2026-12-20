<?php

declare(strict_types=1);

namespace App\CarRental;

use DateTimeImmutable;

class CarRental
{
    private DateTimeImmutable $pickupDate;
    private DateTimeImmutable $returnDate;
    private float $pricePerDay;

    public function __construct(
        DateTimeImmutable $pickupDate,
        DateTimeImmutable $returnDate,
        float $pricePerDay
    ) {
        if ($returnDate <= $pickupDate) {
            throw new \InvalidArgumentException('Дата возврата должна быть позже даты начала аренды');
        }
        $this->pickupDate = $pickupDate;
        $this->returnDate = $returnDate;
        $this->pricePerDay = $pricePerDay;
    }

    public function getDays(): int
    {
        $diff = $this->returnDate->diff($this->pickupDate);
        return (int) $diff->days;
    }

    public function getTotalPrice(): float
    {
        return $this->getDays() * $this->pricePerDay;
    }

    public function isOverdue(): bool
    {
        return (new DateTimeImmutable()) > $this->returnDate;
    }
}