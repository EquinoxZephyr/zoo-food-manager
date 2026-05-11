<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FoodSupplyResource\Pages;
use App\Filament\Resources\FoodSupplyResource\RelationManagers;
use App\Models\FoodSupply;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use App\Models\Animal;
use App\Models\Area;
use Filament\Tables\Columns\TextColumn;

class FoodSupplyResource extends Resource
{
    protected static ?string $model = FoodSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                MorphToSelect::make('feedable')
                    ->label('Feed Target')
                    ->types([
                        MorphToSelect\Type::make(Animal::class)->titleAttribute('name'),
                        MorphToSelect\Type::make(Area::class)->titleAttribute('name'),
                    ])
                    ->searchable() 
                    ->preload()
                    ->required(),

                TextInput::make('food_name')->required(),

                TextInput::make('quantity_kg')
                    ->numeric()
                    ->suffix('kg')
                    ->required(),

                DatePicker::make('expiration_date')
                    ->native(false)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('feedable.name')
                    ->label('Fed To')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('food_name')->searchable(),
                
                TextColumn::make('quantity_kg')
                    ->suffix(' kg')
                    ->sortable(),
                
                TextColumn::make('expiration_date')
                    ->date()
                    ->sortable()
                    ->color(fn ($state) => $state < now() ? 'danger' : 'success'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->requiresConfirmation(),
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
            'index' => Pages\ListFoodSupplies::route('/'),
            'create' => Pages\CreateFoodSupply::route('/create'),
            'edit' => Pages\EditFoodSupply::route('/{record}/edit'),
        ];
    }
}
