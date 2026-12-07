<?php

declare(strict_types=1);

namespace App\Infrastructure;

interface MarkdownRendererInterface
{
    public function render(string $markdown): string;
}
