<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-shopping-cart';
    protected static string | \UnitEnum | null $navigationGroup = 'Produk';
    protected static ?int $navigationSort = 3;
    protected static ?string $label = 'Pesanan';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Info Pesanan')->schema([
                Forms\Components\TextInput::make('order_number')->label('No. Pesanan')->required()->default(Order::generateOrderNumber()),
                Forms\Components\Select::make('product_id')->label('Buku')->relationship('product', 'title'),
                Forms\Components\TextInput::make('quantity')->label('Jumlah')->numeric()->default(1),
                Forms\Components\TextInput::make('total_price')->label('Total Harga')->numeric()->prefix('Rp'),
                Forms\Components\Select::make('status')->label('Status')
                    ->options(['pending'=>'Pending','confirmed'=>'Dikonfirmasi','shipped'=>'Dikirim','completed'=>'Selesai','cancelled'=>'Dibatalkan'])->default('pending'),
            ])->columns(2),
            Section::make('Data Pelanggan')->schema([
                Forms\Components\TextInput::make('customer_name')->label('Nama')->required(),
                Forms\Components\TextInput::make('customer_phone')->label('Telepon')->required(),
                Forms\Components\TextInput::make('customer_email')->label('Email'),
                Forms\Components\Textarea::make('customer_address')->label('Alamat'),
                Forms\Components\Textarea::make('notes')->label('Catatan'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')->label('No. Pesanan')->searchable(),
                Tables\Columns\TextColumn::make('customer_name')->label('Pelanggan')->searchable(),
                Tables\Columns\TextColumn::make('product.title')->label('Buku')->limit(25),
                Tables\Columns\TextColumn::make('total_price')->label('Total')->money('IDR', locale: 'id'),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state) => match($state) {
                        'pending' => 'warning', 'confirmed' => 'info', 'shipped' => 'primary',
                        'completed' => 'success', 'cancelled' => 'danger', default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(['pending'=>'Pending','confirmed'=>'Dikonfirmasi','shipped'=>'Dikirim','completed'=>'Selesai','cancelled'=>'Dibatalkan']),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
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
