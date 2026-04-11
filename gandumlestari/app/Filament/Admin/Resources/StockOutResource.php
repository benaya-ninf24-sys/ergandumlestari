<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StockOutResource\Pages;
use App\Filament\Admin\Resources\StockOutResource\RelationManagers;
use App\Models\StockMovement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockOutResource extends Resource
{
    protected static ?string $model = StockMovement::class;

    protected static ?string $navigationGroup = 'Manajemen Stok';
    protected static ?string $navigationLabel = 'Barang Keluar';
    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static ?string $slug = 'barang-keluar';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->where('type', 'out');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Hidden::make('type')->default('out'),
            Forms\Components\Select::make('product_id')
                ->label('Produk')
                ->relationship('product', 'name')
                ->searchable()
                ->required(),
            Forms\Components\Select::make('warehouse')
                ->label('Dikeluarkan dari Lokasi')
                ->options([
                    'Toko' => 'Toko',
                    'Gudang' => 'Gudang Utama',
                ])
                ->default('Toko')
                ->required(),
            Forms\Components\TextInput::make('qty')
                ->label('Jumlah Keluar/Rusak')
                ->numeric()
                ->required(),
            Forms\Components\DatePicker::make('date')
                ->label('Tanggal')
                ->default(now())
                ->required(),
            Forms\Components\Textarea::make('description')
                ->label('Alasan (Cth: Rusak, Dimakan tikus)')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d-m-Y'),
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk'),
                Tables\Columns\TextColumn::make('qty')
                    ->label('Keluar')
                    ->color('danger'),
                Tables\Columns\TextColumn::make('description')
                    ->label('Alasan'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => route('filament.admin.resources.barang-keluar.edit', $record) . '?viewOnly=1'),
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->url(fn ($record) => route('filament.admin.resources.barang-keluar.edit', $record)),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockOuts::route('/'),
            'create' => Pages\CreateStockOut::route('/create'),
            'edit' => Pages\EditStockOut::route('/{record}/edit'),
        ];
    }
}
