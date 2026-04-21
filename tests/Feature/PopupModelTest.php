<?php

declare(strict_types=1);

use Afea\Cms\Popup\Enums\PopupTriggerType;
use Afea\Cms\Popup\Models\Popup;

it('persists a popup with display rules as json', function (): void {
    $popup = Popup::create([
        'title' => 'Welcome',
        'description' => 'Hello',
        'display_rules' => [
            'trigger_type' => PopupTriggerType::Delay->value,
            'delay_seconds' => 5,
            'target_pages' => ['/'],
        ],
        'is_active' => true,
    ]);

    expect($popup->fresh()->display_rules)->toBe([
        'trigger_type' => 'delay',
        'delay_seconds' => 5,
        'target_pages' => ['/'],
    ]);
});

it('exposes an active scope', function (): void {
    Popup::create(['title' => 'A', 'is_active' => true]);
    Popup::create(['title' => 'B', 'is_active' => false]);

    expect(Popup::query()->active()->count())->toBe(1);
});

it('resolves the trigger type as an enum', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => ['trigger_type' => 'scroll'],
    ]);

    expect($popup->triggerType())->toBe(PopupTriggerType::Scroll);
});

it('returns null trigger type when missing', function (): void {
    $popup = Popup::create(['title' => 'X']);

    expect($popup->triggerType())->toBeNull();
});

it('exposes typed target and excluded pages', function (): void {
    $popup = Popup::create([
        'title' => 'X',
        'display_rules' => [
            'target_pages' => ['/about', '/products/*'],
            'exclude_pages' => ['/checkout'],
        ],
    ]);

    expect($popup->targetPages())->toBe(['/about', '/products/*'])
        ->and($popup->excludedPages())->toBe(['/checkout']);
});
