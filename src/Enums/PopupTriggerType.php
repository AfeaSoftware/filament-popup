<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PopupTriggerType: string implements HasColor, HasLabel
{
    case Immediate = 'immediate';
    case Delay = 'delay';
    case Scroll = 'scroll';
    case ExitIntent = 'exit_intent';

    public function getLabel(): ?string
    {
        return __('afea-popup::trigger_type.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Immediate => 'success',
            self::Delay => 'warning',
            self::Scroll => 'info',
            self::ExitIntent => 'danger',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [
                $case->value => (string) $case->getLabel(),
            ])
            ->all();
    }
}
