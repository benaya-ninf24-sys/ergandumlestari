<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use App\Filament\Admin\Resources\OrderResource;
use App\Models\Tax;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;
    
    public function mutateFormDataBeforeCreate(array $data): array
    {
        // Auto-set pajak checkboxes jika ada tax yang aktif
        $activeTax = Tax::where('is_active', true)->first();
        if ($activeTax) {
            $data['has_tax'] = true;
            $data['is_tax_included'] = true;
        }
        
        return $data;
    }
}
