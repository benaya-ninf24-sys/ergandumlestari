<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ReceivableResource\Pages;
use App\Filament\Admin\Resources\ReceivableResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReceivableResource extends Resource
{
    protected static ?string $model = Order::class; // Numpang ke tabel Order

    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationLabel = 'Buku Piutang';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationIcon = 'heroicon-o-document-magnifying-glass';
    protected static ?string $slug = 'buku-piutang'; // Biar URL gak bentrok sama Order

    // MATIKAN TOMBOL TAMBAH (Karena piutang otomatis tercipta dari Penjualan)
    public static function canCreate(): bool
    {
        return false;
    }

    // SIHIR FILTER: Cuma tampilkan nota yang Sisa Tagihannya > 0
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('remaining_balance', '>', 0)->with('customer');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Nota Piutang')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('order_number')
                                ->label('No. Nota')
                                ->disabled(),
                            Forms\Components\TextInput::make('created_at')
                                ->label('Tanggal Order')
                                ->formatStateUsing(fn ($state) => $state?->format('d-m-Y'))
                                ->disabled(),
                        ]),
                        Forms\Components\TextInput::make('customer.name')
                            ->label('Nama Toko/Pelanggan')
                            ->disabled(),
                    ]),
                
                Forms\Components\Section::make('Rincian Pembayaran')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('grand_total')
                                ->label('Total Pembelian')
                                ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.'))
                                ->disabled(),
                            Forms\Components\TextInput::make('remaining_balance')
                                ->label('Sisa Piutang (Hutang)')
                                ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.'))
                                ->disabled(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Order')
                    ->date('d-m-Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_number')
                    ->label('No. Nota')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Nama Toko')
                    ->searchable(),
                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total Belanja')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.'))
                    ->alignment('right'),
                Tables\Columns\TextColumn::make('remaining_balance')
                    ->label('Sisa Piutang (Hutang)')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.'))
                    ->color('danger')
                    ->weight('bold')
                    ->sortable()
                    ->alignment('right'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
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
            'index' => Pages\ListReceivables::route('/'),
            'view' => Pages\ViewReceivable::route('/{record}'),
        ];
    }
}
