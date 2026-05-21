<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class SettingsPage extends Page
{
    protected static ?string $title = 'Pengaturan Website';
    protected static ?string $navigationLabel = 'Pengaturan';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 0;

    public ?array $data = [];

    public function getView(): string
    {
        return 'filament.pages.settings';
    }

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => Setting::get('site_name'),
            'site_tagline' => Setting::get('site_tagline'),
            'site_description' => Setting::get('site_description'),
            'logo' => Setting::get('logo'),
            'favicon' => Setting::get('favicon'),
            'whatsapp_number' => Setting::get('whatsapp_number'),
            'email' => Setting::get('email'),
            'phone' => Setting::get('phone'),
            'address' => Setting::get('address'),
            'instagram' => Setting::get('instagram'),
            'facebook' => Setting::get('facebook'),
            'youtube' => Setting::get('youtube'),
            'tiktok' => Setting::get('tiktok'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(2)
            ->components([
                Section::make('Informasi Umum')
                    ->description('Pengaturan dasar identitas website')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')->label('Nama Website')->required(),
                        TextInput::make('site_tagline')->label('Tagline'),
                        Textarea::make('site_description')->label('Deskripsi')->rows(3)->columnSpanFull(),
                        FileUpload::make('logo')->label('Logo')->image()->directory('settings'),
                        FileUpload::make('favicon')->label('Favicon')->image()->directory('settings'),
                    ]),
                Section::make('Kontak')
                    ->description('Informasi kontak yang ditampilkan di website')
                    ->columns(2)
                    ->schema([
                        TextInput::make('whatsapp_number')->label('Nomor WhatsApp')
                            ->prefix('+62')->placeholder('81234567890'),
                        TextInput::make('email')->label('Email'),
                        TextInput::make('phone')->label('Telepon'),
                        Textarea::make('address')->label('Alamat')->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Media Sosial')
                    ->description('Link akun media sosial perusahaan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('instagram')->label('Instagram'),
                        TextInput::make('facebook')->label('Facebook'),
                        TextInput::make('youtube')->label('Youtube'),
                        TextInput::make('tiktok')->label('TikTok'),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions())
                            ->alignment(Alignment::End)
                            ->key('form-actions'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }
}
