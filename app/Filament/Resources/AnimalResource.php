<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnimalResource\Pages;
use App\Filament\Resources\AnimalResource\RelationManagers;
use App\Models\Animal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry\TextEntrySize;

class AnimalResource extends Resource
{
    protected static ?string $model = Animal::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->required(),

                Select::make('age_group')
                    ->options([
                        'Infant' => 'Infant',
                        'Juvenile' => 'Juvenile',
                        'Adult' => 'Adult',
                    ])
                    ->required(),

                Select::make('area_id')
                    ->relationship('area', 'name')
                    ->label('Zoo Area')
                    ->required(),

                RichEditor::make('diet_notes') 
                    ->columnSpanFull(),

                FileUpload::make('image_path') 
                    ->image()
                    ->directory('animals')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')->label('Photo')->circular(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('age_group')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Infant' => 'info',
                        'Juvenile' => 'warning',
                        'Adult' => 'success',
                    }),
                TextColumn::make('area.name')
                    ->label('Location')
                    ->icon('heroicon-m-map-pin')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Animal Details')
                    ->schema([
                        TextEntry::make('name')->size(TextEntrySize::Large),
                        TextEntry::make('age_group')->badge(),
                        TextEntry::make('area.name')->label('Lives in'),
                        TextEntry::make('diet_notes')->html(), 
                        
                        ImageEntry::make('image_path')
                            ->label('Animal Photo')
                            ->disk('public') 
                            ->size(200),
                    ])->columns(2),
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
            'index' => Pages\ListAnimals::route('/'),
            'create' => Pages\CreateAnimal::route('/create'),
            'edit' => Pages\EditAnimal::route('/{record}/edit'),
        ];
    }
}
