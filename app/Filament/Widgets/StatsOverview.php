<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Jadwal;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalGuru = User::where('role', 'guru')->count();
        $totalKelas = Kelas::count();
        $totalMapel = MataPelajaran::count();
        $totalJadwal = Jadwal::count();

        $absensiHariIni = Absensi::whereDate('tanggal', Carbon::today())->count();
        $absensiBulanIni = Absensi::whereMonth('tanggal', Carbon::now()->month)->count();

        $tepatWaktu = Absensi::where('status_masuk', 'tepat_waktu')->count();
        $terlambat = Absensi::where('status_masuk', 'terlambat')->count();

        $persenKehadiran = $totalGuru > 0 ? round(($absensiHariIni / $totalGuru) * 100, 1) : 0;

        return [
            Stat::make('Total Guru', $totalGuru)
                ->description('Aktif mengajar')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary')
                ->chart([7, 3, 8, 5, 12, 8, 6]),

            Stat::make('Total Kelas', $totalKelas)
                ->description('Jurusan & rombel')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success')
                ->chart([4, 6, 8, 7, 9, 11, 10]),

            Stat::make('Mata Pelajaran', $totalMapel)
                ->description('Mata pelajaran aktif')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('warning')
                ->chart([3, 5, 7, 6, 8, 10, 12]),

            Stat::make('Total Jadwal', $totalJadwal)
                ->description('Jadwal mengajar')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('info')
                ->chart([5, 7, 9, 8, 11, 13, 15]),

            Stat::make('Absensi Hari Ini', $absensiHariIni . ' / ' . $totalGuru)
                ->description($persenKehadiran . '% kehadiran')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color($persenKehadiran >= 80 ? 'success' : 'danger')
                ->chart([$absensiHariIni, $totalGuru]),

            Stat::make('Kehadiran Bulan Ini', $absensiBulanIni)
                ->description('Total absensi bulan ini')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color('primary'),
        ];
    }
}
