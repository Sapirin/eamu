<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectionResource\Pages;
use App\Models\Section;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([

            // ================= PAGE =================
            Forms\Components\Select::make('page')
                ->label('Page')
                ->options(Page::orderBy('title')->pluck('title', 'slug'))
                ->searchable()
                ->required(),

            // ================= TYPE =================
            Forms\Components\Select::make('type')
                ->required()
                ->options([
                    'hero' => 'Hero',
                    'featured' => 'Featured',
                    'courses' => 'Courses (Homepage)',
                    'news' => 'News',
                    'campus_life' => 'Campus & City Life',
                    'testimonials' => 'Testimonials',
                    'content' => 'Content',
                    'quick_links' => 'Quick Links',
                    'partners' => 'Partners',
                ]),

            // ================= TITLE =================
            Forms\Components\TextInput::make('title')
                ->required(),

            // ================= DESCRIPTION =================
            Forms\Components\Textarea::make('data.description')
                ->label('Section description')
                ->rows(3)
                ->columnSpanFull(),

            // ================= CARDS / ITEMS =================
            Forms\Components\Repeater::make('data.items')
                ->label('Cards / Items')
                ->visible(fn ($get) => $get('type') !== 'partners') // ✅ hide when partners
                ->schema([

                    Forms\Components\Select::make('icon')
                        ->label('Icon')
                        ->options([
                            'map' => 'Map',
                            'calendar' => 'Calendar',
                            'location-marker' => 'Location / Visit',
                            'academic-cap' => 'Study',
                            'clock' => 'Time',
                            'information-circle' => 'Information',
                        ]),

                    Forms\Components\TextInput::make('title')
                        ->required(),

                    Forms\Components\Textarea::make('text')
                        ->label('Description')
                        ->rows(3)
                        ->required(),

                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->disk('public')
                        ->directory(fn ($get) =>
                            $get('type') === 'testimonials'
                                ? 'testimonials'
                                : 'campus'
                        ),

                    Forms\Components\TextInput::make('url')
                        ->label('Link URL')
                        ->required(),

                ])
                ->columns(2)
                ->collapsible()
                ->columnSpanFull(),

            // ================= PARTNERS =================
            Forms\Components\Repeater::make('data.partners')
                ->label('Partners')
                ->visible(fn ($get) => $get('type') === 'partners') // ✅ show only for partners
                ->schema([

                    Forms\Components\FileUpload::make('logo')
                        ->label('Partner Logo')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('partners')
                        ->visibility('public')
                        ->maxSize(1024)
                        ->required(),

                    Forms\Components\TextInput::make('name')
                        ->label('Partner Name')
                        ->required(),

                    Forms\Components\Select::make('partner_type')
                        ->label('Partner Type')
                        ->options([
                            'university' => 'University Partner',
                            'industry'   => 'Industry Partner',
                        ])
                        ->required(),

                    Forms\Components\Textarea::make('description')
                        ->label('Short Description')
                        ->rows(2),

                    Forms\Components\TextInput::make('url')
                        ->label('Website URL')
                        ->url()
                        ->placeholder('https://partner.com'),

                ])
                ->columns(2)
                ->collapsible()
                ->reorderable()
                ->columnSpanFull(),

            // ================= SORT & STATUS =================
            Forms\Components\TextInput::make('sort_order')
                ->numeric()
                ->default(0),

            Forms\Components\Toggle::make('is_active')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page')->label('Page'),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('sort_order'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSections::route('/'),
            'create' => Pages\CreateSection::route('/create'),
            'edit' => Pages\EditSection::route('/{record}/edit'),
        ];
    }
}
