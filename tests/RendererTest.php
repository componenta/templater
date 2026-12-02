<?php

declare(strict_types=1);

use Componenta\Templater\Engine;
use Componenta\Templater\Renderer;
use League\Plates\Template\Template;

it('renders a template with parameter data and exposes the same engine', function (): void {
    $engine = new Engine(__DIR__ . '/fixtures');
    $renderer = new Renderer($engine);

    expect($renderer->engine())->toBe($engine)
        ->and($renderer->render('hello', ['name' => 'Ada <3']))->toBe('Hello Ada &lt;3')
        ->and($engine->make('hello', ['name' => 'Lin'])->render())->toBe('Hello Lin');
});

it('keeps factory defaults and allows explicit template data and render data to override them', function (): void {
    $seen = [];
    $engine = new Engine(__DIR__ . '/fixtures', templateFactory: static function (
        Engine $engine,
        string $name,
    ) use (&$seen): Template {
        $seen[] = [$engine, $name];
        $template = new Template($engine, $name);
        $template->data(['name' => 'default']);

        return $template;
    });

    expect($engine->make('hello')->render())->toBe('Hello default')
        ->and($engine->make('hello', ['name' => 'explicit'])->render())->toBe('Hello explicit')
        ->and((new Renderer($engine))->render('hello', ['name' => 'rendered']))->toBe('Hello rendered')
        ->and($seen)->toBe([[$engine, 'hello'], [$engine, 'hello'], [$engine, 'hello']]);
});
