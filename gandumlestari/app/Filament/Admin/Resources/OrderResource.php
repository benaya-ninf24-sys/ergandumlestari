<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Tax;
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

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->with('customer');
    }

    public static function updateTotals(Get $get, Set $set): void
    {
        // 1. RADAR PENDETEKSI LOKASI 
        // Cek apakah fungsi ini dipanggil dari dalam Repeater (Items) atau dari luar (Root)
        $isFromRepeater = $get('../../items') !== null;

        // Bikin Helper biar gampang ngambil/ngirim data tanpa nyasar
        $getField = fn($field) => $isFromRepeater ? $get('../../' . $field) : $get($field);
        $setField = fn($field, $value) => $isFromRepeater ? $set('../../' . $field, $value) : $set($field, $value);

        // 2. Hitung Subtotal Dasar
        $items = $isFromRepeater ? $get('../../items') : ($get('items') ?? []);
        $subTotal = 0;
        $totalHpp = 0;

        foreach ($items as $item) {
            $qty = (int) ($item['qty'] ?? 1);
            $price = (int) str_replace(',', '', ($item['price'] ?? 0));
            $disc = (int) str_replace(',', '', ($item['discount_amount'] ?? 0));
            $discPercent = (int) ($item['discount_percent'] ?? 0);
            $itemTax = (int) str_replace(',', '', ($item['tax_amount'] ?? 0));
            $hpp = (int) ($item['hpp'] ?? 0);
            
            $itemSubtotal = ($qty * $price) - $disc - ($qty * $price * $discPercent / 100) + $itemTax;
            $subTotal += max(0, $itemSubtotal);
            $totalHpp += ($qty * $hpp);
        }

        // 3. Potong Diskon Summary
        $summaryDiscount = (int) str_replace(',', '', ($getField('discount_total') ?? 0));
        $netSubtotal = $subTotal - $summaryDiscount;

        // 4. Tarik Data Pajak (Aktif)
        $activeTax = Tax::where('is_active', true)->first();
        $taxRate = $activeTax ? (float) $activeTax->rate : 0;

        // 5. Cek Status Checkbox Pajak
        $hasTax = $getField('has_tax') ?? false;
        $isInclusive = $getField('is_tax_included') ?? false;

        // 6. Logika Perhitungan Pajak
        $taxAmount = 0;
        $priceBeforeTax = $netSubtotal;
        $priceIncludingTax = $netSubtotal;

        if ($hasTax && $taxRate > 0) {
            if ($isInclusive) {
                // INCLUSIVE (Pajak nyumput di dalam harga)
                $dpp = $netSubtotal / (1 + ($taxRate / 100));
                $taxAmount = $netSubtotal - $dpp;
                $priceBeforeTax = round($dpp);
                $priceIncludingTax = $netSubtotal;
            } else {
                // EXCLUSIVE (Pajak nambahin tagihan)
                $taxAmount = $netSubtotal * ($taxRate / 100);
                $priceBeforeTax = $netSubtotal;
                $priceIncludingTax = $netSubtotal + $taxAmount;
            }
        }

        $grandTotal = round($priceIncludingTax);

        // 7. TEMBAKKAN HASILNYA KE LAYAR UI
        $setField('sub_total', $subTotal);
        $setField('tax_total', round($taxAmount));
        $setField('price_before_tax', $priceBeforeTax);
        $setField('price_including_tax', round($priceIncludingTax));
        $setField('grand_total', $grandTotal);
    }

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
                                ->searchable()
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if ($state) {
                                        $customer = Customer::find($state);
                                        if ($customer) {
                                            $fullAddress = collect([
                                                $customer->address,
                                                $customer->kecamatan,
                                                $customer->city,
                                                $customer->postal_code
                                            ])->filter()->implode(', ');
                                            
                                            $set('billing_address', $fullAddress);
                                            $set('shipping_address', $fullAddress);
                                        }
                                    } else {
                                        $set('billing_address', null);
                                        $set('shipping_address', null);
                                    }
                                }),
                                
                            DatePicker::make('date')
                                ->label('Tanggal')
                                ->default(now())->required(),
                                
                            DatePicker::make('due_date')
                                ->label('Jatuh Tempo')
                                ->nullable(),
                                
                            TextInput::make('order_number')
                                ->label('No Order')
                                ->disabled()->placeholder('AUTO'),
                                
                            TextInput::make('reference_number')
                                ->label('No Referensi')
                                ->placeholder('cth. INV/20/08/12345'),
                                
                            Select::make('sales_id')
                                ->label('Salesman')
                                ->relationship('sales', 'name')
                                ->searchable()
                                ->preload()
                                ->nullable(),
                                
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
                    ]),

                Section::make('Daftar Produk')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateTotals($get, $set);
                            })
                            ->schema([
                                Select::make('product_id')
                                    ->label('Nama Produk')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        if ($state) {
                                            $product = Product::find($state);
                                            if ($product) {
                                                $set('price', $product->price);
                                                $set('hpp', $product->purchase_price); // Ambil harga modal
                                                $set('unit', 'Pcs');
                                                $qty = (int) ($get('qty') ?? 1);
                                                $disc = (int) ($get('discount_amount') ?? 0);
                                                $set('subtotal', ($qty * $product->price) - $disc);
                                                
                                                // PANGGIL SIHIR TOTAL KESELURUHAN
                                                self::updateTotals($get, $set);
                                            }
                                        }
                                    })
                                    ->columnSpan(2),
                                    
                                Forms\Components\Hidden::make('hpp')->default(0),
                                    
                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->default(1)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateTotals($get, $set);
                                    }),
                                    
                                TextInput::make('unit')
                                    ->label('Satuan')
                                    ->default('Pcs'),
                                    
                                TextInput::make('price')
                                    ->label('Harga')
                                    ->inputMode('decimal')
                                    ->placeholder('Cth: 12000')
                                    ->stripCharacters(',')
                                    ->live()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateTotals($get, $set);
                                    }),
                                    
                                TextInput::make('discount_percent')
                                    ->label('Diskon %')
                                    ->numeric()
                                    ->default(0)
                                    ->live()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateTotals($get, $set);
                                    }),
                                    
                                TextInput::make('discount_amount')
                                    ->label('Diskon')
                                    ->default(0)
                                    ->inputMode('decimal')
                                    ->placeholder('Cth: 2000')
                                    ->stripCharacters(',')
                                    ->live()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateTotals($get, $set);
                                    }),
                                    
                                TextInput::make('tax_amount')
                                    ->label('Pajak')
                                    ->default(0)
                                    ->inputMode('decimal')
                                    ->placeholder('Cth: 1200')
                                    ->stripCharacters(',')
                                    ->live()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateTotals($get, $set);
                                    }),
                                    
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
                                TextInput::make('sub_total')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix('Rp ')
                                    ->formatStateUsing(fn ($state) => number_format($state ?? 0, 0, ',', '.')),
                                    
                                Grid::make(2)->schema([
                                    Checkbox::make('has_tax')
                                        ->label('Pajak')
                                        ->inline()
                                        ->live()
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                                    Checkbox::make('is_tax_included')
                                        ->label('Harga Termasuk Pajak')
                                        ->inline()
                                        ->live()
                                        ->afterStateUpdated(fn (Get $get, Set $set) => self::updateTotals($get, $set)),
                                ]),
                                
                                Grid::make(2)->schema([
                                    TextInput::make('discount_total')
                                        ->label('Diskon')
                                        ->default(0)
                                        ->inputMode('decimal')
                                        ->placeholder('Cth: 5000')
                                        ->stripCharacters(',')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Get $get, Set $set) {
                                            self::updateTotals($get, $set);
                                        }),
                                    TextInput::make('tax_total')
                                        ->label('Pajak (Rp)')
                                        ->default(0)
                                        ->inputMode('decimal')
                                        ->placeholder('Cth: 2500')
                                        ->stripCharacters(',')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Get $get, Set $set) {
                                            self::updateTotals($get, $set);
                                        }),
                                ]),
                                
                                TextInput::make('price_before_tax')
                                    ->label('Harga (Sebelum Pajak)')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix('Rp ')
                                    ->formatStateUsing(fn ($state) => number_format($state ?? 0, 0, ',', '.')),
                                    
                                TextInput::make('price_including_tax')
                                    ->label('Harga Termasuk Pajak')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix('Rp ')
                                    ->formatStateUsing(fn ($state) => number_format($state ?? 0, 0, ',', '.')),
                                    
                                TextInput::make('grand_total')
                                    ->label('Total Pembayaran')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix('Rp ')
                                    ->formatStateUsing(fn ($state) => number_format($state ?? 0, 0, ',', '.')),
                            ])->columnSpan(1),
                        ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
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
                    ->searchable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.'))
                    ->alignment('right')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ?? 'pending'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('cetak_faktur')
                    ->label('Cetak Faktur')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn (Order $record) => route('cetak.faktur', $record))
                    ->openUrlInNewTab(),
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
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
