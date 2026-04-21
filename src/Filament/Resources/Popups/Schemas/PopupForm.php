<?php

declare(strict_types=1);

namespace Afea\Cms\Popup\Filament\Resources\Popups\Schemas;

use Afea\Cms\Popup\Enums\PopupTriggerType;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

final class PopupForm
{
    public static function configure(Schema $schema): Schema
    {
        $mediaCollection = (string) config('afea-popup.media.collection', 'popups/images');

        return $schema->components([
            Grid::make(12)->schema([
                Group::make([
                    Section::make(__('afea-popup::popup.basic_section'))
                        ->description(__('afea-popup::popup.basic_section_description'))
                        ->schema([
                            TextInput::make('title')
                                ->label(__('afea-popup::popup.title'))
                                ->maxLength(255)
                                ->columnSpanFull(),

                            Textarea::make('description')
                                ->label(__('afea-popup::popup.description'))
                                ->maxLength(500)
                                ->columnSpanFull(),

                            TextInput::make('button_text')
                                ->label(__('afea-popup::popup.button_text'))
                                ->maxLength(100),

                            TextInput::make('button_url')
                                ->label(__('afea-popup::popup.button_url'))
                                ->url()
                                ->maxLength(255),
                        ])
                        ->columns(2)
                        ->columnSpanFull()
                        ->collapsible(),

                    Section::make(__('afea-popup::popup.content_section'))
                        ->description(__('afea-popup::popup.content_section_description'))
                        ->schema([
                            RichEditor::make('content')
                                ->hiddenLabel()
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'link'],
                                    ['h1', 'h2', 'h3'],
                                    ['blockquote', 'bulletList', 'orderedList'],
                                    ['customBlocks'],
                                    ['undo', 'redo'],
                                ])
                                ->customBlocks((array) config('afea-cms.rich_content.blocks', []))
                                ->activePanel('customBlocks'),
                        ])
                        ->collapsible(),

                    Section::make(__('afea-popup::popup.rules_section'))
                        ->description(__('afea-popup::popup.rules_section_description'))
                        ->schema([
                            Select::make('display_rules.trigger_type')
                                ->label(__('afea-popup::popup.trigger_type'))
                                ->options(PopupTriggerType::options())
                                ->default(PopupTriggerType::Immediate->value)
                                ->native(false)
                                ->required()
                                ->live(),

                            TextInput::make('display_rules.delay_seconds')
                                ->label(__('afea-popup::popup.delay_seconds'))
                                ->numeric()
                                ->minValue(0)
                                ->default(5)
                                ->visible(fn ($get) => $get('display_rules.trigger_type') === PopupTriggerType::Delay->value),

                            TextInput::make('display_rules.scroll_percentage')
                                ->label(__('afea-popup::popup.scroll_percentage'))
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->default(50)
                                ->visible(fn ($get) => $get('display_rules.trigger_type') === PopupTriggerType::Scroll->value),

                            TagsInput::make('display_rules.target_pages')
                                ->label(__('afea-popup::popup.target_pages'))
                                ->helperText(__('afea-popup::popup.target_pages_help'))
                                ->placeholder(__('afea-popup::popup.add_page'))
                                ->columnSpanFull(),

                            TagsInput::make('display_rules.exclude_pages')
                                ->label(__('afea-popup::popup.exclude_pages'))
                                ->helperText(__('afea-popup::popup.exclude_pages_help'))
                                ->placeholder(__('afea-popup::popup.add_page'))
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->columnSpanFull()
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 8]),

                Group::make([
                    Section::make(__('afea-popup::popup.settings_section'))
                        ->schema([
                            SpatieMediaLibraryFileUpload::make('image')
                                ->label(__('afea-popup::popup.image'))
                                ->collection($mediaCollection)
                                ->image()
                                ->helperText(__('afea-popup::popup.image_help')),

                            TextInput::make('image_url')
                                ->label(__('afea-popup::popup.image_url'))
                                ->url()
                                ->maxLength(500)
                                ->helperText(__('afea-popup::popup.image_url_help')),

                            TextInput::make('order')
                                ->label(__('afea-popup::popup.order'))
                                ->numeric()
                                ->default(0),

                            Toggle::make('is_active')
                                ->label(__('afea-popup::popup.is_active'))
                                ->default(true),

                            Toggle::make('show_once')
                                ->label(__('afea-popup::popup.show_once'))
                                ->default(false)
                                ->helperText(__('afea-popup::popup.show_once_help')),
                        ]),
                ])->columnSpan(['sm' => 12, 'md' => 4]),
            ])->columnSpanFull(),
        ]);
    }
}
