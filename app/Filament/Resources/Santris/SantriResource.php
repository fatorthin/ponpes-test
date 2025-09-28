<?php

namespace App\Filament\Resources\Santris;

use App\Filament\Resources\Santris\Pages\CreateSantri;
use App\Filament\Resources\Santris\Pages\EditSantri;
use App\Filament\Resources\Santris\Pages\ListSantris;
use App\Models\Santri;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;

class SantriResource extends Resource
{
    protected static ?string $model = Santri::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'nama_lengkap';

    protected static ?string $navigationLabel = 'Santri';

    protected static ?string $modelLabel = 'Santri';

    protected static ?string $pluralModelLabel = 'Santri';

    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Santri';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Schemas\Components\Section::make('Data Pribadi')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('nis')
                            ->label('NIS')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('nama_panggilan')
                            ->label('Nama Panggilan')
                            ->maxLength(255),
                        \Filament\Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])
                            ->required(),
                        \Filament\Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\Textarea::make('alamat_lengkap')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->rows(3),
                        \Filament\Forms\Components\TextInput::make('no_telepon')
                            ->label('No. Telepon')
                            ->tel()
                            ->maxLength(255),
                        \Filament\Forms\Components\FileUpload::make('foto')
                            ->label('Foto')
                            ->image()
                            ->directory('santris')
                            ->visibility('public'),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make('Data Orang Tua/Wali')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('nama_ayah')
                            ->label('Nama Ayah')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('nama_ibu')
                            ->label('Nama Ibu')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('pekerjaan_ayah')
                            ->label('Pekerjaan Ayah')
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('pekerjaan_ibu')
                            ->label('Pekerjaan Ibu')
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('no_telepon_ortu')
                            ->label('No. Telepon Orang Tua')
                            ->tel()
                            ->maxLength(255),
                        \Filament\Forms\Components\Textarea::make('alamat_ortu')
                            ->label('Alamat Orang Tua')
                            ->rows(3),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make('Data Asal')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('asal_sekolah')
                            ->label('Asal Sekolah')
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('kelas_terakhir')
                            ->label('Kelas Terakhir')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make('Data Pondok')
                    ->schema([
                        \Filament\Forms\Components\Select::make('class_id')
                            ->label('Kelas')
                            ->relationship('kelas', 'nama_kelas')
                            ->searchable()
                            ->preload(),
                        \Filament\Forms\Components\TextInput::make('kamar_asrama')
                            ->label('Kamar Asrama')
                            ->maxLength(255),
                        \Filament\Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'alumni' => 'Alumni',
                                'drop_out' => 'Drop Out',
                                'pindah' => 'Pindah',
                            ])
                            ->default('aktif')
                            ->required(),
                        \Filament\Forms\Components\DatePicker::make('tanggal_masuk')
                            ->label('Tanggal Masuk')
                            ->required(),
                        \Filament\Forms\Components\DatePicker::make('tanggal_keluar')
                            ->label('Tanggal Keluar'),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make('Data Kesehatan')
                    ->schema([
                        \Filament\Forms\Components\Select::make('golongan_darah')
                            ->label('Golongan Darah')
                            ->options([
                                'A' => 'A',
                                'B' => 'B',
                                'AB' => 'AB',
                                'O' => 'O',
                            ]),
                        \Filament\Forms\Components\Textarea::make('riwayat_penyakit')
                            ->label('Riwayat Penyakit')
                            ->rows(3),
                        \Filament\Forms\Components\Textarea::make('alergi')
                            ->label('Alergi')
                            ->rows(3),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->size(40),
                \Filament\Tables\Columns\TextColumn::make('nis')
                    ->label('NIS')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'L' => 'info',
                        'P' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                        default => $state,
                    }),
                \Filament\Tables\Columns\TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'aktif' => 'success',
                        'alumni' => 'info',
                        'drop_out' => 'danger',
                        'pindah' => 'warning',
                        default => 'gray',
                    }),
                \Filament\Tables\Columns\TextColumn::make('tanggal_masuk')
                    ->label('Tanggal Masuk')
                    ->date('d/m/Y')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'alumni' => 'Alumni',
                        'drop_out' => 'Drop Out',
                        'pindah' => 'Pindah',
                    ]),
                \Filament\Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ]),
                \Filament\Tables\Filters\SelectFilter::make('class_id')
                    ->label('Kelas')
                    ->relationship('kelas', 'nama_kelas'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSantris::route('/'),
            'create' => CreateSantri::route('/create'),
            'edit' => EditSantri::route('/{record}/edit'),
        ];
    }
}
