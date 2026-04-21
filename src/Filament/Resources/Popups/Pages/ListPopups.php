<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament\Resources\Popups\Pages;

use Afea\Cms\Popup\Filament\Resources\Popups\PopupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPopups extends ListRecords
{
    protected static string $resource = PopupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
