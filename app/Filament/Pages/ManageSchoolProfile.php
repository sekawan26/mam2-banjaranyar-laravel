<?php

namespace App\Filament\Pages;

use App\Models\SchoolProfile;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSchoolProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Profil Sekolah';

    protected static ?int $navigationSort = 50;

    protected static string $view = 'filament.pages.manage-school-profile';

    public ?array $data = [];

    public function mount(): void
    {
        $profile = SchoolProfile::current();
        $this->form->fill($profile->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Identitas Sekolah')
                    ->schema([
                        TextInput::make('name')->label('Nama Sekolah')->required(),
                        TextInput::make('tagline')->label('Tagline')->required(),
                        Textarea::make('vision')->label('Visi')->required()->rows(3),
                        Textarea::make('mission')->label('Misi')->required()->rows(6),
                        Textarea::make('history')->label('Sejarah')->required()->rows(6),
                    ])->columns(1),
                Section::make('Kontak')
                    ->schema([
                        Textarea::make('address')->label('Alamat')->required()->rows(2),
                        TextInput::make('phone')->label('Telepon')->required(),
                        TextInput::make('email')->label('Email')->email()->required(),
                    ])->columns(2),
                Section::make('Media')
                    ->schema([
                        FileUpload::make('logo_url')->label('Logo')->image()->directory('profile'),
                        FileUpload::make('hero_image')->label('Gambar Hero')->image()->directory('profile'),
                    ])->columns(2),
                Section::make('Sosial Media')
                    ->schema([
                        TextInput::make('facebook_url')->label('Facebook URL')->url(),
                        TextInput::make('instagram_url')->label('Instagram URL')->url(),
                        TextInput::make('youtube_url')->label('YouTube URL')->url(),
                    ])->columns(1),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $profile = SchoolProfile::current();
        $profile->update($data);

        Notification::make()
            ->title('Profil sekolah berhasil disimpan')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan')
                ->submit('save'),
        ];
    }
}
