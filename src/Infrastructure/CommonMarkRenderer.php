<?php

declare(strict_types=1);

namespace App\Infrastructure;

use League\CommonMark\CommonMarkConverter;

final readonly class CommonMarkRenderer implements MarkdownRendererInterface
{
    private CommonMarkConverter $converter;

    public function __construct()
    {
        $this->converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    public function render(string $markdown): string
    {
        return (string) $this->converter->convert($markdown);
    }
}
