<?php

declare(strict_types=1);

namespace Componenta\Templater;

interface RendererInterface
{
    /** @param array<array-key, mixed> $params */
    public function render(string $template, array $params = []): string;
}
