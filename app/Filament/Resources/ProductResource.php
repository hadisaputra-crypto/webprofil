<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Models\Category;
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

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-book-open';
    protected static string | \UnitEnum | null $navigationGroup = 'Produk';
    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Buku';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Buku')
                    ->columnSpanFull()
                    ->schema([
                        Forms\Components\TextInput::make('title')->label('Judul Buku')->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                        Forms\Components\Select::make('category_id')->label('Kategori')
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'product')),
                        Forms\Components\TextInput::make('author')->label('Penulis'),
                        Forms\Components\TextInput::make('isbn')->label('ISBN'),
                        Forms\Components\TextInput::make('publisher')->label('Penerbit')->default('NasMedia Publishing'),
                        Forms\Components\TextInput::make('year')->label('Tahun')->numeric(),
                        Forms\Components\TextInput::make('pages_count')->label('Jumlah Halaman')->numeric(),
                        Forms\Components\Textarea::make('excerpt')->label('Ringkasan')->rows(3),
                        Forms\Components\RichEditor::make('description')->label('Deskripsi')->columnSpanFull(),
                    ])->columns(2),
                Section::make('Harga & Stok')
                    ->schema([
                        Forms\Components\TextInput::make('price')->label('Harga')->numeric()->required()->prefix('Rp'),
                        Forms\Components\TextInput::make('sale_price')->label('Harga Promo')->numeric()->prefix('Rp'),
                        Forms\Components\TextInput::make('stock')->label('Stok')->numeric()->default(0),
                        Forms\Components\TextInput::make('weight')->label('Berat'),
                        Forms\Components\TextInput::make('dimensions')->label('Dimensi'),
                    ])->columns(3),
                Section::make('Gambar')
                    ->schema([
                        Forms\Components\FileUpload::make('cover_image')->label('Cover Buku')->image()->directory('products'),
                    ]),
                Section::make('SEO & Pengaturan')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')->label('Meta Title'),
                        Forms\Components\Textarea::make('meta_description')->label('Meta Description'),
                        Forms\Components\Toggle::make('is_featured')->label('Unggulan'),
                        Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                        Forms\Components\TextInput::make('order')->label('Urutan')->numeric()->default(0),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')->label('Cover')->circular(),
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->sortable()->limit(30),
                Tables\Columns\TextColumn::make('author')->label('Penulis')->searchable(),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori')->sortable(),
                Tables\Columns\TextColumn::make('price')->label('Harga')->money('IDR', locale: 'id'),
                Tables\Columns\TextColumn::make('stock')->label('Stok')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('Unggulan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->defaultSort('order')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')->label('Kategori')->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_featured')->label('Unggulan'),
                Tables\Filters\TernaryFilter::make('is_active')->label('Aktif'),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
