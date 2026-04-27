<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Akademik';

    protected static ?string $navigationLabel = 'Siswa';

    protected static ?string $pluralModelLabel = 'Siswa';

    protected static ?string $modelLabel = 'Siswa';

    protected static ?int $navigationSort = 30;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nis')->label('NIS')->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('name')->label('Nama Lengkap')->required(),
                Forms\Components\Select::make('gender')->label('Jenis Kelamin')
                    ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])->required(),
                Forms\Components\DatePicker::make('birth_date')->label('Tanggal Lahir'),
                Forms\Components\TextInput::make('class_name')->label('Kelas')->required()
                    ->placeholder('X MIPA 1 / XI IPS 2 / XII MIPA 1'),
                Forms\Components\TextInput::make('parent_name')->label('Nama Orang Tua / Wali'),
                Forms\Components\TextInput::make('phone')->label('Telepon')->tel(),
                Forms\Components\Select::make('status')->label('Status')
                    ->options(['AKTIF' => 'Aktif', 'LULUS' => 'Lulus', 'NONAKTIF' => 'Non-Aktif'])
                    ->default('AKTIF')->required(),
                Forms\Components\Textarea::make('address')->label('Alamat')->rows(2)->columnSpanFull(),
                Forms\Components\FileUpload::make('photo')->label('Foto')->image()->directory('students'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('class_name')
            ->columns([
                Tables\Columns\TextColumn::make('nis')->label('NIS')->searchable(),
                Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('class_name')->label('Kelas')->sortable(),
                Tables\Columns\TextColumn::make('gender')->label('L/P'),
                Tables\Columns\BadgeColumn::make('status')->label('Status')
                    ->colors(['success' => 'AKTIF', 'warning' => 'LULUS', 'danger' => 'NONAKTIF']),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(['AKTIF' => 'Aktif', 'LULUS' => 'Lulus', 'NONAKTIF' => 'Non-Aktif']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
