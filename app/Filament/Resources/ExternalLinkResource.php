<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExternalLinkResource\Pages;
use App\Models\ExternalLink;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExternalLinkResource extends Resource
{
    protected static ?string $model = ExternalLink::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-link';
    protected static string | \UnitEnum | null $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Tautan Eksternal';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Tautan')
                    ->columnSpanFull()
                    ->schema([
                        Forms\Components\TextInput::make('title')->label('Judul')->required(),
                        Forms\Components\TextInput::make('url')->label('URL')->required()->url(),
                        Forms\Components\TextInput::make('icon')->label('Icon (FontAwesome)')
                            ->helperText('Contoh: fa-solid fa-globe, fa-brands fa-google-scholar'),
                        Forms\Components\Select::make('target')->label('Target Buka')
                            ->options(['_blank' => 'Tab Baru', '_self' => 'Tab Sama'])->default('_blank'),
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
                Tables\Columns\TextColumn::make('url')->label('URL')->limit(40),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
                Tables\Columns\TextColumn::make('order')->label('Urutan')->sortable(),
            ])
            ->defaultSort('order')
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExternalLinks::route('/'),
            'create' => Pages\CreateExternalLink::route('/create'),
            'edit' => Pages\EditExternalLink::route('/{record}/edit'),
        ];
    }
}
