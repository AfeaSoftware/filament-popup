<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament;

use Afea\Cms\Core\Filament\Plugins\BaseCmsPlugin;
use Afea\Cms\Popup\Filament\Resources\Popups\PopupResource;
use Filament\Panel;

final class PopupPlugin extends BaseCmsPlugin
{
    public function id(): string
    {
        return 'popup';
    }

    public function label(): string
    {
        return 'Popup';
    }

    public function installCommand(): string
    {
        return 'afea:install:popup';
    }

    public function register(Panel $panel): void
    {
        $this->resources = [
            PopupResource::class,
        ];

        parent::register($panel);
    }
}
