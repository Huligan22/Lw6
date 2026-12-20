<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\CarRental\CarRental;
use DateTimeImmutable;

$rental = new CarRental(
    pickupDate: new DateTimeImmutable('2024-01-01'),
    returnDate: new DateTimeImmutable('2024-01-05'),
    pricePerDay: 3000.0
);

echo 'Дней аренды: ' . $rental->getDays() . PHP_EOL;
echo 'Общая стоимость: ' . $rental->getTotalPrice() . ' руб.' . PHP_EOL;
echo 'Просрочена: ' . ($rental->isOverdue() ? 'Да' : 'Нет') . PHP_EOL;