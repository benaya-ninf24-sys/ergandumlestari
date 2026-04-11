<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use App\Filament\Admin\Resources\OrderResource;
use App\Models\Tax;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function mutateFormDataBeforeFill(array $data): array
    {
        // Auto-set pajak checkboxes jika ada tax yang aktif
        $activeTax = Tax::where('is_active', true)->first();
        if ($activeTax) {
            $data['has_tax'] = true;
            $data['is_tax_included'] = true;
        }
        
        // Trigger calculation setelah data diisi
        $get = function($key) use ($data) {
            return $data[$key] ?? null;
        };
        $set = function($key, $value) use (&$data) {
            $data[$key] = $value;
        };
        
        OrderResource::updateTotals($get, $set);
        
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
