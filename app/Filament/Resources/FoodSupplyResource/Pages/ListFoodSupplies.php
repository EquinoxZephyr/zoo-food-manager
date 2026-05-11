<?php

namespace App\Filament\Resources\FoodSupplyResource\Pages;

use App\Filament\Resources\FoodSupplyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFoodSupplies extends ListRecords
{
    protected static string $resource = FoodSupplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
