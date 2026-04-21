<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament\Resources\Popups\Tables;

use Afea\Cms\Popup\Enums\PopupTriggerType;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

final class PopupsTable
{
    public static function configure(Table $table): Table
    {
        $mediaCollection = (string) config('afea-popup.media.collection', 'popups/images');

        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->label(__('afea-popup::popup.image'))
                    ->collection($mediaCollection)
                    ->conversion('preview')
                    ->circular()
                    ->imageSize(40)
                    ->toggleable(),

                TextColumn::make('title')
                    ->label(__('afea-popup::popup.title'))
                    ->limit(50)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('display_rules.trigger_type')
                    ->label(__('afea-popup::popup.trigger_type'))
                    ->badge()
                    ->alignCenter()
                    ->formatStateUsing(fn ($state) => PopupTriggerType::tryFrom((string) $state)?->getLabel() ?? '—')
                    ->color(fn ($state) => PopupTriggerType::tryFrom((string) $state)?->getColor() ?? 'gray')
                    ->sortable(),

                TextColumn::make('order')
                    ->label(__('afea-popup::popup.order'))
                    ->alignCenter()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('afea-popup::popup.is_active'))
                    ->alignCenter()
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label(__('afea-popup::popup.created_at'))
                    ->dateTime('d.m.Y H:i')
                    ->since()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(__('afea-popup::popup.is_active'))
                    ->native(false),

                SelectFilter::make('trigger_type')
                    ->label(__('afea-popup::popup.trigger_type'))
                    ->options(PopupTriggerType::options())
                    ->attribute('display_rules->trigger_type')
                    ->native(false),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }
}
