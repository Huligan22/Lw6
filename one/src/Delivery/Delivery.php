<?php

declare(strict_types=1);

namespace App\Delivery;

use DateTimeImmutable;

class Delivery
{
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $estimatedAt;
    private ?DateTimeImmutable $deliveredAt;

    public function __construct(
        DateTimeImmutable $createdAt,
        DateTimeImmutable $estimatedAt,
        ?DateTimeImmutable $deliveredAt = null
    ) {
        $this->createdAt = $createdAt;
        $this->estimatedAt = $estimatedAt;
        $this->deliveredAt = $deliveredAt;
    }

    public function isLate(): bool
    {
        if ($this->deliveredAt === null) {
            return (new DateTimeImmutable()) > $this->estimatedAt;
        }
        return $this->deliveredAt > $this->estimatedAt;
    }

    public function getDelayMinutes(): int
    {
        if (!$this->isLate()) {
            return 0;
        }
        $referenceTime = $this->deliveredAt ?? new DateTimeImmutable();
        $diff = $referenceTime->getTimestamp() - $this->estimatedAt->getTimestamp();
        return (int) floor($diff / 60);
    }

    public function getDeliveryTime(): int
    {
        if ($this->deliveredAt === null) {
            throw new \LogicException('Доставка еще не завершена');
        }
        $diff = $this->deliveredAt->getTimestamp() - $this->createdAt->getTimestamp();
        return (int) floor($diff / 60);
    }
}