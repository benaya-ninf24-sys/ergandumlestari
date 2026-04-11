<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CustomerResource\Pages;
use App\Filament\Admin\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Pelanggan')
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Customer')
                            ->disabled()
                            ->placeholder('Dibuat Otomatis (CUST-0001)'),

                        TextInput::make('name')
                            ->label('Nama Lengkap / Toko')
                            ->required(),

                        TextInput::make('phone')
                            ->label('No. Telepon / WA')
                            ->tel(),

                        Select::make('sales_id')
                            ->label('Sales Penanggung Jawab')
                            ->relationship('sales', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih Sales...'),
                    ])->columns(2),

                Section::make('Alamat Lengkap')
                    ->schema([
                        Textarea::make('address')
                            ->label('Nama Jalan / Detail Alamat')
                            ->required()
                            ->columnSpanFull(),

                        Grid::make(3)->schema([
                            TextInput::make('kecamatan')
                                ->label('Kecamatan'),
                            
                            TextInput::make('city')
                                ->label('Kota / Kabupaten'),

                            TextInput::make('postal_code')
                                ->label('Kode Pos')
                                ->numeric(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Customer')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('name')
                    ->label('Nama Pelanggan')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('phone')
                    ->label('No. Telepon')
                    ->searchable(),
                    
                TextColumn::make('city')
                    ->label('Kota'),
            ])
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'view' => Pages\ViewCustomer::route('/{record}'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
