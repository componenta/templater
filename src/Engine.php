<?php

declare(strict_types=1);

namespace Componenta\Templater;

use League\Plates\Template\Template;

class Engine extends \League\Plates\Engine
{
    /** @var null|callable(self, string): Template */
    private mixed $templateFactory = null;

    /** @param (callable(self, string): Template)|null $templateFactory */
    public function __construct(
        ?string $directory = null,
        string $fileExtension = 'phtml',
        ?callable $templateFactory = null,
    ) {
        parent::__construct($directory, $fileExtension);

        if ($templateFactory !== null) {
            $this->setTemplateFactory($templateFactory);
        }
    }

    /** @param callable(self, string): Template $factory */
    public function setTemplateFactory(callable $factory): void
    {
        $this->templateFactory = static fn(self $engine, string $name): Template => $factory($engine, $name);
    }

    /** @param array<array-key, mixed> $data */
    public function make($name, array $data = []): Template
    {
        if ($this->templateFactory === null) {
            return parent::make($name, $data);
        }

        $template = ($this->templateFactory)($this, $name);
        if ($data !== []) {
            $template->data($data);
        }

        return $template;
    }
}
