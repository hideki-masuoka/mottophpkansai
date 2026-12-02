<?php

declare(strict_types=1);

namespace App\Domain;

enum EventStatus: string
{
    case Upcoming = 'upcoming';
    case Past = 'past';
}
