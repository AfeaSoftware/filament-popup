<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament\Resources\Popups;

use Afea\Cms\Popup\Filament\Resources\Popups\Pages\CreatePopup;
use Afea\Cms\Popup\Filament\Resources\Popups\Pages\EditPopup;
use Afea\Cms\Popup\Filament\Resources\Popups\Pages\ListPopups;
use Afea\Cms\Popup\Filament\Resources\Popups\Schemas\PopupForm;
use Afea\Cms\Popup\Filament\Resources\Popups\Tables\PopupsTable;
use Afea\Cms\Popup\Models\Popup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PopupResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<Popup> */
        return config('afea-popup.models.popup', Popup::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    public static function getNavigationLabel(): string
    {
        return __('afea-popup::popup.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-popup::popup.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-popup::popup.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-popup.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-popup.filament.navigation_sort', 40);
    }

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PopupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PopupsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPopups::route('/'),
            'create' => CreatePopup::route('/create'),
            'edit' => EditPopup::route('/{record}/edit'),
        ];
    }
}
