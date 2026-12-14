<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\ClockInterface;
use DateTimeImmutable;
use DateTimeZone;

final readonly class SystemClock implements ClockInterface
{
    public function __construct(
        private string $timezone = 'Asia/Tokyo',
    ) {}

    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone($this->timezone));
    }
}
