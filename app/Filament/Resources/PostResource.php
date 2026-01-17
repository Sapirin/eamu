<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\TextInput::make('title')
            ->required()
            ->live(onBlur: true)
            ->afterStateUpdated(fn ($state, $set) =>
                $set('slug', Str::slug($state))
            ),

        Forms\Components\TextInput::make('slug')
            ->required()
            ->unique(ignoreRecord: true),


        Forms\Components\Select::make('type')
            ->options([
                'news' => 'News',
                'event' => 'Event',
            ])
            ->required(),

        Forms\Components\Textarea::make('excerpt'),

        Forms\Components\RichEditor::make('content')
            ->required()
            ->columnSpanFull(),

        Forms\Components\DateTimePicker::make('published_at'),
       Forms\Components\FileUpload::make('image')
    ->label('Featured image')
    ->image()
    ->imageEditor()
    ->directory('posts')
    ->disk('public')
    ->maxSize(2048)
    ->helperText('Recommended: 1200 × 630 px'),


    ]);
}
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('title')->searchable(),
            Tables\Columns\TextColumn::make('type'),
            Tables\Columns\TextColumn::make('published_at')->date(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ]);
}


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
