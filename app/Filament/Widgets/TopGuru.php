<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopGuru extends BaseWidget
{
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 1;

    protected function getTableHeading(): string
    {
        return '🏆 Top 5 Guru dengan Kehadiran Tertinggi';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()
                    ->where('role', 'guru')
                    ->withCount(['absensi as total_hadir' => function ($query) {
                        $query->whereNotNull('waktu_masuk');
                    }])
                    ->orderBy('total_hadir', 'desc')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Guru')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_hadir')
                    ->label('Total Hadir')
                    ->sortable()
                    ->alignCenter()
                    ->color('success')
                    ->weight('bold'),
                Tables\Columns\IconColumn::make('status')
                    ->label('Predikat')
                    ->icon(
                        fn($record) =>
                        $record->total_hadir > 20
                            ? 'heroicon-o-trophy'
                            : 'heroicon-o-user'
                    )
                    ->color(
                        fn($record) =>
                        $record->total_hadir > 20
                            ? 'warning'
                            : 'gray'
                    ),
            ]);
    }
}
