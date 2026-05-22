<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;
use Filament\Widgets\Widget;

class QuickInfo extends Widget
{
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 1;

    // Tentukan view yang akan digunakan
    protected static string $view = 'filament.widgets.quick-info';

    protected function getViewData(): array
    {
        $totalGuru = User::where('role', 'guru')->count();

        $belumAbsenHariIni = User::where('role', 'guru')
            ->whereDoesntHave('absensi', function ($query) {
                $query->whereDate('tanggal', Carbon::today());
            })
            ->count();

        $sudahAbsen = User::where('role', 'guru')
            ->whereHas('absensi', function ($query) {
                $query->whereDate('tanggal', Carbon::today());
            })
            ->count();

        $terlambatHariIni = Absensi::whereDate('tanggal', Carbon::today())
            ->where('status_masuk', 'terlambat')
            ->count();

        return [
            'belumAbsen' => $belumAbsenHariIni,
            'sudahAbsen' => $sudahAbsen,
            'terlambat' => $terlambatHariIni,
            'totalGuru' => $totalGuru,
            'persentase' => $totalGuru > 0 ? round(($sudahAbsen / $totalGuru) * 100, 1) : 0,
        ];
    }
}
