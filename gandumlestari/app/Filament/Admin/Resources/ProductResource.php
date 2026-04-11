<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductResource\Pages;
use App\Filament\Admin\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Section::make('Informasi Barang')
                    ->description('Masukkan detail produk Gandum Lestari')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('code')
                            ->label('Kode Barang')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('AUTO (akan dibuat otomatis)'),
                        \Filament\Forms\Components\TextInput::make('name')
                            ->label('Nama Barang')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('stock')
                            ->label('Qty Stok Saat Ini')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ])->columns(2),

                \Filament\Forms\Components\Section::make('Harga')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('purchase_price')
                            ->label('Harga Modal / Beli')
                            ->required()
                            ->inputMode('decimal')
                            ->placeholder('Cth: 10000')
                            ->prefix('Rp')
                            ->stripCharacters(','),
                        \Filament\Forms\Components\TextInput::make('price')
                            ->label('Harga Jual per Satuan')
                            ->required()
                            ->inputMode('decimal')
                            ->placeholder('Cth: 12000')
                            ->prefix('Rp')
                            ->stripCharacters(','),
                    ])->columns(2),
                    
                \Filament\Forms\Components\Section::make('Konversi Satuan')
                    ->description('Untuk Barang Masuk: 1 Unit/Dus = berapa PCS')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('qty_per_unit')
                            ->label('Qty PCS per 1 Unit/Dus')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->helperText('Contoh: 1 Dus = 4 PCS, isi "4"'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('index')
                    ->label('No')
                    ->rowIndex(),
                \Filament\Tables\Columns\TextColumn::make('code')
                    ->label('Kode Barang')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('stock')
                    ->label('Qty')
                    ->numeric()
                    ->sortable()
                    ->color(fn ($state): string => match (true) {
                        $state === null || $state == 0 => 'warning',
                        $state <= 10 => 'danger',
                        $state <= 50 => 'warning',
                        default => 'success',
                    }),
                \Filament\Tables\Columns\TextColumn::make('purchase_price')
                    ->label('Harga Beli')
                    ->numeric()
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('price')
                    ->label('Harga Jual')
                    ->numeric()
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\ViewAction::make(),
                \Filament\Tables\Actions\EditAction::make(),
                \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'view' => Pages\ViewProduct::route('/{record}'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
