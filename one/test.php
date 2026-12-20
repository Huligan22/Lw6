<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Delivery\Delivery;
use DateTimeImmutable;

$now = new DateTimeImmutable();

$delivery = new Delivery(
    createdAt: $now->modify('-2 hours'),
    estimatedAt: $now->modify('-30 minutes'),
    deliveredAt: $now->modify('+15 minutes')
);

echo 'Опоздание: ' . ($delivery->isLate() ? 'Да' : 'Нет') . PHP_EOL;
echo 'Минут опоздания: ' . $delivery->getDelayMinutes() . PHP_EOL;
echo 'Время доставки (мин): ' . $delivery->getDeliveryTime() . PHP_EOL;