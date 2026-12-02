<?php

declare(strict_types=1);

namespace App\Domain;

interface SiteConfigRepositoryInterface
{
    public function get(): SiteConfig;
}
