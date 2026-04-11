<?php

namespace App\Filament\Admin\Resources\StockInResource\Pages;

use App\Filament\Admin\Resources\StockInResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStockIns extends ListRecords
{
    protected static string $resource = StockInResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
