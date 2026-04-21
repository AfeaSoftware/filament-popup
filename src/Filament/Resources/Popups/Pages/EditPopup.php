<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament\Resources\Popups\Pages;

use Afea\Cms\Popup\Filament\Resources\Popups\PopupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPopup extends EditRecord
{
    protected static string $resource = PopupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
