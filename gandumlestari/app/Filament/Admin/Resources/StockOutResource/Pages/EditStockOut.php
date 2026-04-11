<?php

namespace App\Filament\Admin\Resources\StockOutResource\Pages;

use App\Filament\Admin\Resources\StockOutResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditStockOut extends EditRecord
{
    protected static string $resource = StockOutResource::class;

    protected function getHeaderActions(): array
    {
        $isViewOnly = request()->has('viewOnly');
        
        if ($isViewOnly) {
            return [
                Actions\EditAction::make()
                    ->label('Edit')
                    ->url(fn (Model $record) => route('filament.admin.resources.barang-keluar.edit', $record))
                    ->button(),
                Actions\DeleteAction::make(),
            ];
        }
        
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->record]) . '?viewOnly=1');
    }

    public function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        $isViewOnly = request()->has('viewOnly');
        $form = parent::form($form);
        
        if ($isViewOnly) {
            $form->schema(
                collect($form->getComponents())
                    ->map(function ($component) {
                        if (method_exists($component, 'disabled')) {
                            $component->disabled();
                        }
                        return $component;
                    })->toArray()
            );
        }
        
        return $form;
    }
}
