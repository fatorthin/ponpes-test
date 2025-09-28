<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('santri_id')
                    ->relationship('santri', 'nama_lengkap')
                    ->required(),
                Select::make('schedule_id')
                    ->relationship('schedule', fn($query) => $query->select(['id', 'kelas_id', 'subject_id', 'hari']))
                    ->getOptionLabelFromRecordUsing(fn($record) => "{$record->kelas->nama_kelas} - {$record->subject->nama_mapel} ({$record->hari})")
                    ->required(),
                Select::make('ustadz_id')
                    ->relationship('ustadz', 'nama_lengkap')
                    ->required(),
                DatePicker::make('tanggal')
                    ->required(),
                Select::make('status')
                    ->options(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'])
                    ->default('hadir')
                    ->required(),
                TimePicker::make('jam_masuk'),
                TimePicker::make('jam_keluar'),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
                TextInput::make('bukti_izin'),
                Hidden::make('input_by')
                    ->default(auth()->id())
                    ->required(),
            ]);
    }
}
