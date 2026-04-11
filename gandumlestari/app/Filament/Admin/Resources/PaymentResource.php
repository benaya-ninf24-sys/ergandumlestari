<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PaymentResource\Pages;
use App\Filament\Admin\Resources\PaymentResource\RelationManagers;
use App\Models\Payment;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Pembayaran';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Pembayaran')
                    ->schema([
                        Forms\Components\Select::make('order_id')
                            ->label('Nomor Nota (Order)')
                            ->relationship('order', 'order_number')
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $order = Order::find($state);
                                    $set('amount', $order->remaining_balance);
                                }
                            }),

                        Forms\Components\DatePicker::make('payment_date')
                            ->label('Tanggal Bayar')
                            ->default(now())
                            ->required(),

                        Forms\Components\TextInput::make('amount')
                            ->label('Jumlah Bayar (Rp)')
                            ->required()
                            ->inputMode('decimal')
                            ->placeholder('Cth: 50000')
                            ->stripCharacters(',')
                            ->helperText(function (Get $get) {
                                $orderId = $get('order_id');
                                if ($orderId) {
                                    $order = Order::find($orderId);
                                    return 'Sisa Tagihan saat ini: Rp ' . number_format($order->remaining_balance, 0, ',', '.');
                                }
                                return null;
                            }),

                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options([
                                'Cash' => 'Cash',
                                'Transfer BCA' => 'Transfer BCA',
                                'Transfer Mandiri' => 'Transfer Mandiri',
                                'Giro / Cek' => 'Giro / Cek',
                            ])
                            ->default('Cash')
                            ->required(),

                        Forms\Components\TextInput::make('reference_number')
                            ->label('No. Referensi / Bukti Transfer'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan (Contoh: Pembayaran DP 1)')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Tanggal')
                    ->date('d-m-Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('order.order_number')
                    ->label('No. Nota')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('order.customer.name')
                    ->label('Customer')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah Bayar')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.'))
                    ->color('success')
                    ->weight('bold')
                    ->alignment('right'),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode'),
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view' => Pages\ViewPayment::route('/{record}'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
