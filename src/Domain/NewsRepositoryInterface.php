<?php

declare(strict_types=1);

namespace App\Domain;

interface NewsRepositoryInterface
{
    /**
     * @return list<NewsItem>
     */
    public function findAll(): array;
}
