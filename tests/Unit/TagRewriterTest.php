<?php

declare(strict_types=1);

use Onelegdev\Refit\Blade\TagRewriter;

beforeEach(function (): void {
    $this->rewriter = new TagRewriter;
});

it('renames both ends of a paired tag', function (): void {
    $result = $this->rewriter->rename(
        '<x-app-logo :sidebar="true">slot</x-app-logo>',
        'x-app-logo',
        'x-ui.app-logo',
    );

    expect($result)->toBe('<x-ui.app-logo :sidebar="true">slot</x-ui.app-logo>');
});

it('leaves a longer tag sharing the same prefix alone', function (): void {
    $result = $this->rewriter->rename(
        '<x-app-logo /> <x-app-logo-icon />',
        'x-app-logo',
        'x-ui.app-logo',
    );

    expect($result)->toBe('<x-ui.app-logo /> <x-app-logo-icon />');
});

it('adds a missing attribute straight after the tag name', function (): void {
    $result = $this->rewriter->addAttribute(
        '<flux:toast.group>'.PHP_EOL.'    <flux:toast />'.PHP_EOL.'</flux:toast.group>',
        'flux:toast.group',
        'position',
        'top end',
    );

    expect($result)->toBe(
        '<flux:toast.group position="top end">'.PHP_EOL.'    <flux:toast />'.PHP_EOL.'</flux:toast.group>',
    );
});

it('leaves a tag that already carries the attribute alone', function (): void {
    $source = '<flux:toast.group position="bottom center"><flux:toast.group :position="$position">';

    $result = $this->rewriter->addAttribute($source, 'flux:toast.group', 'position', 'top end');

    expect($result)->toBe($source);
});

it('adds the attribute only to the tag it was given', function (): void {
    $result = $this->rewriter->addAttribute(
        '<flux:toast.group><flux:toast.group.item /></flux:toast.group>',
        'flux:toast.group',
        'position',
        'top end',
    );

    expect($result)->toBe('<flux:toast.group position="top end"><flux:toast.group.item /></flux:toast.group>');
});
