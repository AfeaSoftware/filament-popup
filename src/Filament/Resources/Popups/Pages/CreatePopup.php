<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament\Resources\Popups\Pages;

use Afea\Cms\Popup\Filament\Resources\Popups\PopupResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePopup extends CreateRecord
{
    protected static string $resource = PopupResource::class;
}
