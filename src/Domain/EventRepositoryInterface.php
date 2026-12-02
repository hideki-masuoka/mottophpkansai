<?php

declare(strict_types=1);

namespace App\Domain;

interface EventRepositoryInterface
{
    /**
     * @return list<Event>
     */
    public function findAll(): array;
}
