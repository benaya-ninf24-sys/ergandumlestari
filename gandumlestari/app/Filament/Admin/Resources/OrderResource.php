<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('General')
                    ->schema([
                        Grid::make(4)->schema([
                            Select::make('customer_id')
                                ->label('Customer')
                                ->relationship('customer', 'name')
                                ->searchable()->required(),
                                
                            DatePicker::make('date')
                                ->label('Tanggal')
                                ->default(now())->required(),
                                
                            TextInput::make('order_number')
                                ->label('No Order')
                                ->disabled()->placeholder('AUTO'),
                                
                            Select::make('warehouse')
                                ->label('Gudang')
                                ->options(['Toko' => 'Toko', 'Gudang' => 'Gudang'])
                                ->default('Toko'),

                            Select::make('sales_id')
                                ->label('Salesman')
                                ->relationship('sales', 'name')
                                ->searchable(),
                                
                            TextInput::make('status')
                                ->label('Status')
                                ->default('Belum Dikirim')
                                ->readOnly(),
                                
                            TextInput::make('reference_number')
                                ->label('No Referensi')
                                ->placeholder('cth. INV/20/08/12345'),
                                
                            Select::make('branch')
                                ->label('Cabang')
                                ->options(['Pusat' => 'Pusat', 'Cabang 1' => 'Cabang 1'])
                                ->default('Pusat'),
                        ]),

                        Grid::make(2)->schema([
                            Textarea::make('billing_address')->label('Alamat Penagihan'),
                            Textarea::make('shipping_address')->label('Alamat Pengiriman'),
                        ]),

                        Grid::make(4)->schema([
                            Select::make('currency')
                                ->label('Mata Uang')
                                ->options(['Rupiah' => 'Rupiah', 'USD' => 'USD'])
                                ->default('Rupiah'),
                        ]),
                        
                        Checkbox::make('has_tax')->label('Pajak')->inline(),
                        Checkbox::make('is_tax_included')->label('Harga Termasuk Pajak')->inline(),
                    ]),

                Section::make('Daftar Produk')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Nama Produk')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->required()
                                    ->columnSpan(2),
                                    
                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->default(1)
                                    ->required(),
                                    
                                TextInput::make('unit')
                                    ->label('Satuan')
                                    ->default('Pcs'),
                                    
                                TextInput::make('price')
                                    ->label('Harga')
                                    ->numeric(),
                                    
                                TextInput::make('discount_percent')
                                    ->label('Diskon %')
                                    ->numeric()
                                    ->default(0),
                                    
                                TextInput::make('discount_amount')
                                    ->label('Diskon')
                                    ->numeric()
                                    ->default(0),
                                    
                                TextInput::make('tax_amount')
                                    ->label('Pajak')
                                    ->numeric()
                                    ->default(0),
                                    
                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->readOnly(),
                            ])
                            ->columns(4)
                            ->addActionLabel('Tambah Barang')
                            ->defaultItems(1)
                            ->columnSpanFull()
                    ]),

                Section::make('Ringkasan Total')
                    ->schema([
                        Grid::make(2)->schema([
                            Grid::make(1)->schema([
                                Textarea::make('notes')->label('Keterangan')->placeholder('Keterangan khusus dari customer'),
                            ])->columnSpan(1),
                            
                            Grid::make(1)->schema([
                                TextInput::make('sub_total')->label('Subtotal')->numeric()->readOnly()->prefix('Rp '),
                                Grid::make(2)->schema([
                                    TextInput::make('discount_total')->label('Diskon')->numeric()->default(0),
                                    TextInput::make('tax_total')->label('Pajak')->numeric()->default(0),
                                ]),
                                TextInput::make('grand_total')->label('Total')->numeric()->readOnly()->prefix('Rp ')->extraInputAttributes(['style' => 'font-weight: bold; font-size: 1.2rem;']),
                            ])->columnSpan(1),
                        ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('index')
                    ->label('No')
                    ->rowIndex(),

                Tables\Columns\TextColumn::make('order_number')
                    ->label('No Penjualan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d-m-Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('warehouse')
                    ->label('Gudang'),

                Tables\Columns\TextColumn::make('sales.name')
                    ->label('Salesman'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status'),

                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->numeric()
                    ->prefix('Rp ')
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->label('Total Keseluruhan')),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
