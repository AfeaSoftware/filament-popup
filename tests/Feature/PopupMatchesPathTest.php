<?php

declare(strict_types=1);

use Afea\Cms\Popup\Models\Popup;

it('matches every path when no targets are defined', function (): void {
    $popup = Popup::create(['title' => 'X']);

    expect($popup->matchesPath('/anywhere'))->toBeTrue()
        ->and($popup->matchesPath('/'))->toBeTrue();
});

it('matches the wildcard target', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => ['target_pages' => ['*']],
    ]);

    expect($popup->matchesPath('/anywhere'))->toBeTrue();
});

it('matches exact paths', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => ['target_pages' => ['/about']],
    ]);

    expect($popup->matchesPath('/about'))->toBeTrue()
        ->and($popup->matchesPath('/aboutus'))->toBeFalse();
});

it('matches glob-style prefixes', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => ['target_pages' => ['/products/*']],
    ]);

    expect($popup->matchesPath('/products/123'))->toBeTrue()
        ->and($popup->matchesPath('/products'))->toBeFalse()
        ->and($popup->matchesPath('/other'))->toBeFalse();
});

it('excludes pages even if they match a target', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => [
            'target_pages' => ['*'],
            'exclude_pages' => ['/checkout', '/admin/*'],
        ],
    ]);

    expect($popup->matchesPath('/home'))->toBeTrue()
        ->and($popup->matchesPath('/checkout'))->toBeFalse()
        ->and($popup->matchesPath('/admin/settings'))->toBeFalse();
});

it('normalizes missing leading slashes in the input path', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => ['target_pages' => ['/about']],
    ]);

    expect($popup->matchesPath('about'))->toBeTrue();
});
