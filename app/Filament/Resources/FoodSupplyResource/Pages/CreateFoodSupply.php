<?php

namespace App\Filament\Resources\FoodSupplyResource\Pages;

use App\Filament\Resources\FoodSupplyResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateFoodSupply extends CreateRecord
{
    protected static string $resource = FoodSupplyResource::class;

    protected function getCreatedNotification(): ?\Filament\Notifications\Notification
    {
        return \Filament\Notifications\Notification::make()
            ->success()
            ->title('Successfully Created')
            ->body('The food supply has been created successfully.');
    }
}
