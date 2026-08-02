<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageBranches extends ManageRecords
{
    protected static string $resource = BranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title(__('Branch Created'))
                        ->body(__('The new branch has been added successfully.'))
                        ->duration(1500)
                ),
        ];
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('Branch Created'))
            ->body(__('The new branch has been added successfully.'))
            ->duration(1500);
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('Branch Updated'))
            ->body(__('Branch details have been saved.'))
            ->duration(1500);
    }

    protected function getDeletedNotification(): ?Notification
    {
        return Notification::make()
            ->danger()
            ->title(__('Branch Deleted'))
            ->body(__('The branch has been removed successfully.'))
            ->duration(1500);
    }
}
