<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StockInResource\Pages;
use App\Filament\Admin\Resources\StockInResource\RelationManagers;
use App\Models\StockMovement;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockInResource extends Resource
{
    protected static ?string $model = StockMovement::class;

    protected static ?string $navigationGroup = 'Manajemen Stok';
    protected static ?string $navigationLabel = 'Barang Masuk';
    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';
    protected static ?string $slug = 'barang-masuk';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->where('type', 'in');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Hidden::make('type')->default('in'),
            
            Forms\Components\Section::make('Informasi Barang Masuk')
                ->schema([
                    Forms\Components\Select::make('product_id')
                        ->label('Produk')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set, Get $get) {
                            if ($state) {
                                $product = Product::find($state);
                                if ($product) {
                                    $set('qty_unit', 0);
                                    $set('qty_remaining', 0);
                                    $set('qty', 0);
                                }
                            }
                        }),
                        
                    Forms\Components\Select::make('supplier_id')
                        ->label('Supplier Pengirim')
                        ->relationship('supplier', 'name')
                        ->searchable()
                        ->required(),
                        
                    Forms\Components\Select::make('warehouse')
                        ->label('Diterima di Lokasi')
                        ->options([
                            'Toko' => 'Toko',
                            'Gudang' => 'Gudang Utama',
                        ])
                        ->default('Toko')
                        ->required(),
                ]),
            
            Forms\Components\Section::make('Konversi Satuan (Perkalian Gaib)')
                ->description('sistem otomatis menghitung PCS dari jumlah Unit/Dus')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        TextInput::make('qty_unit')
                            ->label('Jumlah Unit/Dus')
                            ->numeric()
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                $product = Product::find($get('product_id'));
                                if ($product) {
                                    $qtyUnit = (int) ($state ?? 0);
                                    $qtyRemaining = (int) ($get('qty_remaining') ?? 0);
                                    $totalQty = ($qtyUnit * $product->qty_per_unit) + $qtyRemaining;
                                    $set('qty', $totalQty);
                                }
                            }),
                            
                        Forms\Components\Placeholder::make('unit_info')
                            ->label('Info Unit')
                            ->content(function (Get $get) {
                                $product = Product::find($get('product_id'));
                                if ($product) {
                                    return "{$product->qty_per_unit} PCS per Unit";
                                }
                                return 'Pilih produk dulu';
                            }),
                    ]),
                    
                    TextInput::make('qty_remaining')
                        ->label('+ Sisa Eceran/Satuan Kecil')
                        ->numeric()
                        ->default(0)
                        ->helperText('Misal: 5 Dus + 2 eceran, isi "2"')
                        ->live()
                        ->afterStateUpdated(function ($state, Get $get, Set $set) {
                            $product = Product::find($get('product_id'));
                            if ($product) {
                                $qtyUnit = (int) ($get('qty_unit') ?? 0);
                                $qtyRemaining = (int) ($state ?? 0);
                                $totalQty = ($qtyUnit * $product->qty_per_unit) + $qtyRemaining;
                                $set('qty', $totalQty);
                            }
                        }),
                    
                    TextInput::make('qty')
                        ->label('Total PCS (Hasil Perhitungan - Boleh Diedit Manual)')
                        ->numeric()
                        ->required()
                        ->live()
                        ->extraAttributes(['style' => 'font-weight: bold; background-color: #f0f9ff;']),
                ]),
            
            Forms\Components\Section::make('Detail Transaksi')
                ->schema([
                    Forms\Components\DatePicker::make('date')
                        ->label('Tanggal')
                        ->default(now())
                        ->required(),
                    
                    Forms\Components\Textarea::make('description')
                        ->label('Keterangan (Cth: Dari Supplier)')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('No')
                    ->rowIndex(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d-m-Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable(),
                Tables\Columns\TextColumn::make('supplier.name')
                    ->label('Supplier')
                    ->searchable(),
                Tables\Columns\TextColumn::make('qty_unit')
                    ->label('Unit')
                    ->numeric()
                    ->default(0)
                    ->alignment('center'),
                Tables\Columns\TextColumn::make('qty_remaining')
                    ->label('Eceran')
                    ->numeric()
                    ->default(0)
                    ->alignment('center'),
                Tables\Columns\TextColumn::make('qty')
                    ->label('Total PCS')
                    ->numeric()
                    ->color('success')
                    ->weight('bold')
                    ->alignment('center'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListStockIns::route('/'),
            'create' => Pages\CreateStockIn::route('/create'),
            'view' => Pages\ViewStockIn::route('/{record}'),
            'edit' => Pages\EditStockIn::route('/{record}/edit'),
        ];
    }
}
