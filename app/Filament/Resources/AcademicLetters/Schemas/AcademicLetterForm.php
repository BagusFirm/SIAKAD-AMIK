<?php

namespace App\Filament\Resources\AcademicLetters\Schemas;

use App\Models\Student;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class AcademicLetterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')
                    ->label('Mahasiswa')
                    ->relationship('student.user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('jenis')
                    ->label('Jenis Surat')
                    ->options([
                        'aktif_kuliah' => 'Surat Aktif Kuliah',
                        'magang' => 'Surat Magang',
                        'bebas_lab' => 'Surat Bebas Lab',
                        'bebas_perpus' => 'Surat Bebas Perpustakaan',
                    ])
                    ->required(),

                Textarea::make('keperluan')
                    ->label('Keperluan')
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'submitted' => 'Submitted',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('draft')
                    ->required(),

                FileUpload::make('file')
                    ->label('Lampiran Dokumen (PDF)')
                    ->directory('academic_letters')
                    ->visibility('public')
                    ->downloadable()
                    ->openable()
                    ->previewable()
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(2048) // 2MB
                    ->columnSpanFull()
                    ->nullable(),

                Select::make('requested_by')
                    ->label('Diajukan Oleh')
                    ->relationship('requester', 'name')
                    ->default(fn () => Auth::id())
                    ->disabled(),

                Select::make('approved_by')
                    ->label('Disetujui Oleh')
                    ->relationship('approver', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->disabled(),

                DateTimePicker::make('approved_at')
                    ->label('Waktu Persetujuan')
                    ->nullable()
                    ->disabled(),
            ]);
    }
}
