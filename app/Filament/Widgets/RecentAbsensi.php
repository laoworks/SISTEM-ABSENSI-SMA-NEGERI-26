<?php

namespace App\Filament\Widgets;

use App\Models\Absensi;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentAbsensi extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Absensi::query()
                    ->with('user')
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Guru')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('waktu_masuk')
                    ->label('Jam Masuk')
                    ->time('H:i:s'),
                Tables\Columns\TextColumn::make('waktu_pulang')
                    ->label('Jam Pulang')
                    ->formatStateUsing(fn($record) => $record->waktu_pulang ? \Carbon\Carbon::parse($record->waktu_pulang)->format('H:i:s') : '-')
                    ->default('-'),
                Tables\Columns\BadgeColumn::make('status_masuk')
                    ->label('Status')
                    ->colors([
                        'success' => 'tepat_waktu',
                        'danger' => 'terlambat',
                    ])
                    ->formatStateUsing(fn($state) => $state == 'tepat_waktu' ? '✓ Tepat Waktu' : '⚠ Terlambat'),
                Tables\Columns\ImageColumn::make('foto_masuk')
                    ->label('Foto')
                    ->circular()
                    ->width(40)
                    ->height(40),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getTableHeading(): string
    {
        return '📋 10 Absensi Terbaru';
    }
}
