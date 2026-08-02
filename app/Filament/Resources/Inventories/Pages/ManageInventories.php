<?php

namespace App\Filament\Resources\Inventories\Pages;

use App\Filament\Exports\InventoryExporter;
use App\Filament\Imports\InventoryImporter;
use App\Filament\Resources\Inventories\InventoryResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ManageRecords;

class ManageInventories extends ManageRecords
{
    protected static string $resource = InventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make()
                ->label(__('Import'))
                ->importer(InventoryImporter::class),
            ExportAction::make()
                ->label(__('Export'))
                ->exporter(InventoryExporter::class),
        ];
    }
}
