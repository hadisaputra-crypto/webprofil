<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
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

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-newspaper';
    protected static string | \UnitEnum | null $navigationGroup = 'Konten';
    protected static ?int $navigationSort = 4;
    protected static ?string $label = 'Artikel';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Artikel')
                    ->columnSpanFull()
                    ->schema([
                        Forms\Components\TextInput::make('title')->label('Judul')->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                        Forms\Components\Select::make('category_id')->label('Kategori')
                            ->relationship('category', 'name', fn ($query) => $query->where('type', 'article')),
                        Forms\Components\Select::make('user_id')->label('Penulis')->relationship('user', 'name'),
                        Forms\Components\Textarea::make('excerpt')->label('Ringkasan')->rows(3),
                        Forms\Components\RichEditor::make('content')->label('Konten')->columnSpanFull(),
                        Forms\Components\FileUpload::make('featured_image')->label('Gambar Utama')->image()->directory('articles'),
                    ])->columns(2),
                Section::make('Publikasi')
                    ->schema([
                        Forms\Components\Toggle::make('is_published')->label('Terbitkan'),
                        Forms\Components\DateTimePicker::make('published_at')->label('Tanggal Terbit'),
                    ])->columns(2),
                Section::make('SEO')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')->label('Meta Title'),
                        Forms\Components\Textarea::make('meta_description')->label('Meta Description'),
                        Forms\Components\TextInput::make('meta_keywords')->label('Meta Keywords'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')->label('Gambar')->circular(),
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->sortable()->limit(40),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori'),
                Tables\Columns\TextColumn::make('views')->label('Views')->sortable(),
                Tables\Columns\IconColumn::make('is_published')->label('Terbit')->boolean(),
                Tables\Columns\TextColumn::make('published_at')->label('Tanggal Terbit')->dateTime('d M Y'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')->label('Kategori')->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_published')->label('Status Terbit'),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
