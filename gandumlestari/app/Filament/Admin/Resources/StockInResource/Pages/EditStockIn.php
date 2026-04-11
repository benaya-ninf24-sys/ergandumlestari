<?php

namespace App\Filament\Admin\Resources\StockInResource\Pages;

use App\Filament\Admin\Resources\StockInResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStockIn extends EditRecord
{
    protected static string $resource = StockInResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
