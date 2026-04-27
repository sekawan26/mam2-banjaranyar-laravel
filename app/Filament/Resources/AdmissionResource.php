<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdmissionResource\Pages;
use App\Models\Admission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdmissionResource extends Resource
{
    protected static ?string $model = Admission::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Inbox';

    protected static ?string $navigationLabel = 'PPDB';

    protected static ?string $pluralModelLabel = 'PPDB';

    protected static ?string $modelLabel = 'Pendaftar PPDB';

    protected static ?int $navigationSort = 41;

    public static function getNavigationBadge(): ?string
    {
        $count = static::$model::where('status', Admission::STATUS_PENDING)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('registration_no')->label('No. Pendaftaran')->disabled(),
                Forms\Components\Select::make('status')->label('Status')
                    ->options(Admission::STATUSES)->required(),
                Forms\Components\TextInput::make('full_name')->label('Nama Lengkap')->required(),
                Forms\Components\Select::make('gender')->label('Jenis Kelamin')
                    ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])->required(),
                Forms\Components\TextInput::make('birth_place')->label('Tempat Lahir'),
                Forms\Components\DatePicker::make('birth_date')->label('Tanggal Lahir'),
                Forms\Components\TextInput::make('phone')->label('Telepon')->tel()->required(),
                Forms\Components\TextInput::make('email')->email(),
                Forms\Components\TextInput::make('previous_school')->label('Asal SMP/MTs')->required(),
                Forms\Components\TextInput::make('parent_name')->label('Nama Orang Tua/Wali')->required(),
                Forms\Components\TextInput::make('parent_phone')->label('Telepon Orang Tua')->tel()->required(),
                Forms\Components\Select::make('program_choice')->label('Pilihan Program')
                    ->options([
                        'MIPA' => 'MIPA',
                        'IPS' => 'IPS',
                        'KEAGAMAAN' => 'Keagamaan',
                    ])->required(),
                Forms\Components\Textarea::make('address')->label('Alamat')->rows(2)->columnSpanFull()->required(),
                Forms\Components\Textarea::make('notes')->label('Catatan')->rows(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('registration_no')->label('No. Daftar')->searchable(),
                Tables\Columns\TextColumn::make('full_name')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('gender')->label('L/P'),
                Tables\Columns\TextColumn::make('program_choice')->label('Pilihan'),
                Tables\Columns\TextColumn::make('previous_school')->label('Asal Sekolah')->limit(30),
                Tables\Columns\BadgeColumn::make('status')->label('Status')
                    ->colors([
                        'warning' => Admission::STATUS_PENDING,
                        'success' => Admission::STATUS_ACCEPTED,
                        'danger' => Admission::STATUS_REJECTED,
                    ]),
                Tables\Columns\TextColumn::make('created_at')->label('Daftar')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(Admission::STATUSES),
                Tables\Filters\SelectFilter::make('program_choice')->label('Program')
                    ->options(['MIPA' => 'MIPA', 'IPS' => 'IPS', 'KEAGAMAAN' => 'Keagamaan']),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdmissions::route('/'),
            'view' => Pages\ViewAdmission::route('/{record}'),
            'edit' => Pages\EditAdmission::route('/{record}/edit'),
        ];
    }
}
