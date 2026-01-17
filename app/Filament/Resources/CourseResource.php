<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
Forms\Components\FileUpload::make('image')
    ->label('Course image')
    ->image()
    ->imageEditor()
    ->disk('public')
    ->directory('courses')
    ->visibility('public')
    ->maxSize(2048)
    ->helperText('Recommended: 1200×600px')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
    ->columnSpanFull(),


            Forms\Components\Select::make('faculty_id')
                ->relationship('faculty', 'name')
                ->required(),

            Forms\Components\Select::make('course_category_id')
                ->relationship('category', 'name')
                ->required(),

            Forms\Components\TextInput::make('title')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set) =>
                    $set('slug', Str::slug($state))
                ),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),


            Forms\Components\TextInput::make('degree')
                ->placeholder('BSc, MSc, PhD'),

            Forms\Components\TextInput::make('duration')
                ->placeholder('3 years'),

            Forms\Components\TextInput::make('study_mode')
                ->placeholder('Full-time / Part-time'),

            Forms\Components\Textarea::make('summary'),

            Forms\Components\RichEditor::make('description')
                ->required(),

            Forms\Components\Repeater::make('entry_requirements')
                ->schema([
                    Forms\Components\TextInput::make('item')->required(),
                ])
                ->columnSpanFull(),

            Forms\Components\Repeater::make('fees')
                ->schema([
                    Forms\Components\TextInput::make('label'),
                    Forms\Components\TextInput::make('amount'),
                ])
                ->columnSpanFull(),

            Forms\Components\Toggle::make('is_published')
                ->default(true),

        ]);
    }


    public static function table(Table $table): Table
    {
    return $table->columns([
        Tables\Columns\TextColumn::make('title')->searchable(),
        Tables\Columns\TextColumn::make('faculty.name')->label('Faculty'),
        Tables\Columns\TextColumn::make('category.name')->label('Level'),
        Tables\Columns\IconColumn::make('is_published')->boolean(),
        Tables\Columns\TextColumn::make('created_at')->date(),
    ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
