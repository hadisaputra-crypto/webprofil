<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromoResource\Pages;
use App\Models\Promo;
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
use Illuminate\Support\Str;

class PromoResource extends Resource
{
    protected static ?string $model = Promo::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-megaphone';
    protected static string | \UnitEnum | null $navigationGroup = 'Produk';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Informasi Promo')
                ->columnSpanFull()
                ->schema([
                Forms\Components\TextInput::make('title')->label('Judul')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('description')->label('Deskripsi Singkat'),
                Forms\Components\RichEditor::make('content')->label('Konten')->columnSpanFull(),
                Forms\Components\FileUpload::make('image')->label('Gambar')->image()->directory('promos'),
                Forms\Components\FileUpload::make('banner_image')->label('Banner')->image()->directory('promos'),
            ]),
            Section::make('Detail Promo')->schema([
                Forms\Components\TextInput::make('discount_percent')->label('Diskon (%)')->numeric()->suffix('%'),
                Forms\Components\TextInput::make('discount_amount')->label('Diskon (Rp)')->numeric()->prefix('Rp'),
                Forms\Components\TextInput::make('promo_code')->label('Kode Promo'),
                Forms\Components\DatePicker::make('start_date')->label('Mulai'),
                Forms\Components\DatePicker::make('end_date')->label('Berakhir'),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\TextInput::make('order')->label('Urutan')->numeric()->default(0),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('promo_code')->label('Kode')->badge(),
                Tables\Columns\TextColumn::make('discount_percent')->label('Diskon %')->suffix('%'),
                Tables\Columns\TextColumn::make('end_date')->label('Berakhir')->date('d M Y'),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->defaultSort('order')
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromos::route('/'),
            'create' => Pages\CreatePromo::route('/create'),
            'edit' => Pages\EditPromo::route('/{record}/edit'),
        ];
    }
}
