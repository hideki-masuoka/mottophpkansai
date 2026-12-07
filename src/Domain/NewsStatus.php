<?php

declare(strict_types=1);

namespace App\Domain;

enum NewsStatus: string
{
    case Published = 'published';
    case Draft = 'draft';
}
