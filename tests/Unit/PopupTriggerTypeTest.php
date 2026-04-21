<?php

declare(strict_types=1);

use Afea\Cms\Popup\Enums\PopupTriggerType;

it('ships four trigger cases', function (): void {
    expect(PopupTriggerType::cases())->toHaveCount(4);
});

it('maps each case to a Filament color', function (): void {
    expect(PopupTriggerType::Immediate->getColor())->toBe('success')
        ->and(PopupTriggerType::Delay->getColor())->toBe('warning')
        ->and(PopupTriggerType::Scroll->getColor())->toBe('info')
        ->and(PopupTriggerType::ExitIntent->getColor())->toBe('danger');
});

it('returns a value=>label option map', function (): void {
    $options = PopupTriggerType::options();

    expect($options)->toHaveCount(4)
        ->and($options['immediate'])->toBeString()
        ->and($options['scroll'])->toBeString();
});
