<?php

namespace App\Filament\Resources\FoodSupplyResource\Pages;

use App\Filament\Resources\FoodSupplyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditFoodSupply extends EditRecord
{
    protected static string $resource = FoodSupplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Successfully Saved')
            ->body('The food supply data has been updated.');
    }
}
