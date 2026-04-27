<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Models\Teacher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'SDM';

    protected static ?string $navigationLabel = 'Guru';

    protected static ?string $pluralModelLabel = 'Guru';

    protected static ?string $modelLabel = 'Guru';

    protected static ?int $navigationSort = 20;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nip')->label('NIP')->maxLength(50),
                Forms\Components\TextInput::make('name')->label('Nama Lengkap')->required(),
                Forms\Components\TextInput::make('position')->label('Jabatan')->required(),
                Forms\Components\TextInput::make('subject')->label('Mata Pelajaran'),
                Forms\Components\TextInput::make('email')->email(),
                Forms\Components\TextInput::make('phone')->label('Telepon')->tel(),
                Forms\Components\FileUpload::make('photo')->label('Foto')->image()->directory('teachers'),
                Forms\Components\Textarea::make('bio')->label('Biodata')->rows(3)->columnSpanFull(),
                Forms\Components\TextInput::make('order')->label('Urutan')->numeric()->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->circular(),
                Tables\Columns\TextColumn::make('nip')->label('NIP')->searchable(),
                Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('position')->label('Jabatan'),
                Tables\Columns\TextColumn::make('subject')->label('Mapel'),
                Tables\Columns\TextColumn::make('order')->label('Urut')->sortable(),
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
            'index' => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
