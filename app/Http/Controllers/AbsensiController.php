<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Helpers\Helper;  // <-- TAMBAHKAN INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AbsensiController extends Controller
{
    /**
     * Dashboard Guru - Production
     */
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Data absensi hari ini dari DATABASE
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Data statistik dari DATABASE
        $totalHadir = Absensi::where('user_id', $user->id)
            ->whereNotNull('waktu_masuk')
            ->count();

        $totalTerlambat = Absensi::where('user_id', $user->id)
            ->where('status_masuk', 'terlambat')
            ->count();

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $hadirBulanIni = Absensi::where('user_id', $user->id)
            ->whereYear('tanggal', $tahunIni)
            ->whereMonth('tanggal', $bulanIni)
            ->whereNotNull('waktu_masuk')
            ->count();

        $tepatWaktuBulanIni = Absensi::where('user_id', $user->id)
            ->whereYear('tanggal', $tahunIni)
            ->whereMonth('tanggal', $bulanIni)
            ->where('status_masuk', 'tepat_waktu')
            ->count();

        // Data logo dan pengaturan dari DATABASE
        $dashboardLogo = null;
        $appName = 'Sistem Absensi Selfie';

        try {
            $logoSetting = \App\Models\Pengaturan::where('key', 'logo_dashboard')->first();
            if ($logoSetting && $logoSetting->value) {
                $dashboardLogo = $logoSetting->value;
            }

            $appNameSetting = \App\Models\Pengaturan::where('key', 'app_name')->first();
            if ($appNameSetting && $appNameSetting->value) {
                $appName = $appNameSetting->value;
            }
        } catch (\Exception $e) {
            // Gunakan default
        }

        // Debug: Cek di log
        Log::info('Dashboard Data:', [
            'absensi_hari_ini' => $absensiHariIni ? $absensiHariIni->toArray() : null,
            'total_hadir' => $totalHadir,
            'total_terlambat' => $totalTerlambat,
            'hadir_bulan_ini' => $hadirBulanIni,
            'tepat_waktu_bulan_ini' => $tepatWaktuBulanIni,
        ]);

        return view('guru.dashboard', compact(
            'absensiHariIni',
            'totalHadir',
            'totalTerlambat',
            'hadirBulanIni',
            'tepatWaktuBulanIni',
            'bulanIni',
            'dashboardLogo',
            'appName'
        ));
    }


    /**
     * Halaman Absensi Selfie - Production Mode
     */
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Production Mode - Validasi waktu AKTIF
        $jamSekarang = Carbon::now();
        $batasMasuk = Carbon::today()->setTime(6, 0);
        $batasAkhirMasuk = Carbon::today()->setTime(9, 0);
        $batasPulang = Carbon::today()->setTime(13, 0);
        $batasAkhirPulang = Carbon::today()->setTime(16, 0);

        $bisaAbsenMasuk = !$absensiHariIni && $jamSekarang->between($batasMasuk, $batasAkhirMasuk);
        $bisaAbsenPulang = $absensiHariIni && !$absensiHariIni->waktu_pulang &&
            $jamSekarang->between($batasPulang, $batasAkhirPulang);

        $sisaWaktuMasuk = $bisaAbsenMasuk ? $batasAkhirMasuk->diffInMinutes($jamSekarang) : 0;
        $sisaWaktuPulang = $bisaAbsenPulang ? $batasAkhirPulang->diffInMinutes($jamSekarang) : 0;

        // Ambil data untuk logo dan nama aplikasi
        $dashboardLogo = null;
        $appName = 'Sistem Absensi Selfie';

        try {
            $logoSetting = \App\Models\Pengaturan::where('key', 'logo_dashboard')->first();
            if ($logoSetting && $logoSetting->value) {
                $dashboardLogo = asset($logoSetting->value);
            }

            $appNameSetting = \App\Models\Pengaturan::where('key', 'app_name')->first();
            if ($appNameSetting && $appNameSetting->value) {
                $appName = $appNameSetting->value;
            }
        } catch (\Exception $e) {
            // Gunakan default jika error
        }

        return view('guru.absensi', compact(
            'absensiHariIni',
            'bisaAbsenMasuk',
            'bisaAbsenPulang',
            'sisaWaktuMasuk',
            'sisaWaktuPulang',
            'dashboardLogo',
            'appName'  // <-- TAMBAHKAN INI
        ));
    }
    /**
     * Proses Absen Masuk - Production Mode
     */
    public function absenMasuk(Request $request)
    {
        Log::info('=== PRODUCTION: ABSEN MASUK ===');
        Log::info('User ID: ' . Auth::id());

        try {
            $request->validate([
                'foto' => 'required|string'
            ]);

            $user = Auth::user();
            $today = Carbon::today();
            $now = Carbon::now();

            // Cek apakah sudah absen hari ini
            $existing = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $today)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absen masuk hari ini'
                ], 400);
            }

            // Production Mode - Validasi waktu masuk
            $batasAwalMasuk = Carbon::today()->setTime(6, 0);
            $batasAkhirMasuk = Carbon::today()->setTime(9, 0);

            if ($now->lt($batasAwalMasuk)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absen masuk dimulai pukul 06:00 WIB'
                ], 400);
            }

            if ($now->gt($batasAkhirMasuk)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Waktu absen masuk sudah berakhir pukul 09:00 WIB'
                ], 400);
            }

            // Proses foto base64
            $imageData = $request->foto;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'absensi/masuk_' . $user->id . '_' . $today->format('Ymd_His') . '.png';

            // Pastikan folder absensi ada
            if (!Storage::disk('public')->exists('absensi')) {
                Storage::disk('public')->makeDirectory('absensi');
            }

            // Simpan foto
            Storage::disk('public')->put($imageName, base64_decode($imageData));

            // Tentukan status (tepat waktu atau terlambat)
            $batasTepatWaktu = Carbon::today()->setTime(7, 0);
            $status = $now->lte($batasTepatWaktu) ? 'tepat_waktu' : 'terlambat';

            // Simpan absensi
            $absensi = Absensi::create([
                'user_id' => $user->id,
                'tanggal' => $today,
                'waktu_masuk' => $now,
                'foto_masuk' => $imageName,
                'status_masuk' => $status,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            Log::info('Absensi berhasil disimpan! ID: ' . $absensi->id);

            $message = $status == 'tepat_waktu' ? '✅ Absen masuk berhasil (Tepat Waktu)' : '⚠️ Absen masuk berhasil (Terlambat)';

            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $status,
                'waktu' => $now->format('H:i:s')
            ]);
        } catch (\Exception $e) {
            Log::error('Error absen masuk: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Proses Absen Pulang - Production Mode
     */
    public function absenPulang(Request $request)
    {
        Log::info('=== PRODUCTION: ABSEN PULANG ===');

        try {
            $request->validate([
                'foto' => 'required|string'
            ]);

            $user = Auth::user();
            $today = Carbon::today();
            $now = Carbon::now();

            $absensi = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $today)
                ->first();

            if (!$absensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum absen masuk hari ini'
                ], 400);
            }

            if ($absensi->waktu_pulang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen pulang hari ini'
                ], 400);
            }

            // Production Mode - Validasi waktu pulang
            $batasAwalPulang = Carbon::today()->setTime(13, 0);
            $batasNormalPulang = Carbon::today()->setTime(14, 0);
            $batasAkhirPulang = Carbon::today()->setTime(16, 0);

            if ($now->lt($batasAwalPulang)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absen pulang dimulai pukul 13:00 WIB'
                ], 400);
            }

            if ($now->gt($batasAkhirPulang)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Waktu absen pulang sudah berakhir pukul 16:00 WIB'
                ], 400);
            }

            // Proses foto
            $imageData = $request->foto;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'absensi/pulang_' . $user->id . '_' . $today->format('Ymd_His') . '.png';

            Storage::disk('public')->put($imageName, base64_decode($imageData));

            $status = $now->lte($batasNormalPulang) ? 'tepat_waktu' : 'lebih_awal';

            $absensi->update([
                'waktu_pulang' => $now,
                'foto_pulang' => $imageName,
                'status_pulang' => $status
            ]);

            $message = $status == 'tepat_waktu' ? '✅ Absen pulang berhasil (Tepat Waktu)' : '⚠️ Absen pulang berhasil (Lebih Awal)';

            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $status,
                'waktu' => $now->format('H:i:s')
            ]);
        } catch (\Exception $e) {
            Log::error('Error absen pulang: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Riwayat Absensi
     */
    public function riwayat()
    {
        $absensi = Absensi::where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        $totalKehadiran = Absensi::where('user_id', Auth::id())
            ->whereNotNull('waktu_masuk')
            ->count();

        $totalTerlambat = Absensi::where('user_id', Auth::id())
            ->where('status_masuk', 'terlambat')
            ->count();

        $bulanIni = Absensi::where('user_id', Auth::id())
            ->whereYear('tanggal', Carbon::now()->year)
            ->whereMonth('tanggal', Carbon::now()->month)
            ->whereNotNull('waktu_masuk')
            ->count();

        return view('guru.riwayat', compact(
            'absensi',
            'totalKehadiran',
            'totalTerlambat',
            'bulanIni'
        ));
    }

    /**
     * Jadwal Saya
     */
    public function jadwalSaya()
    {
        $jadwal = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->get();

        $hariIni = Carbon::now()->locale('id')->dayName;
        $jadwalHariIni = $jadwal->where('hari', $hariIni);

        $totalJamMingguan = 0;
        foreach ($jadwal as $j) {
            $start = Carbon::parse($j->jam_mulai);
            $end = Carbon::parse($j->jam_selesai);
            $totalJamMingguan += $end->diffInHours($start);
        }

        return view('guru.jadwal', compact(
            'jadwal',
            'jadwalHariIni',
            'hariIni',
            'totalJamMingguan'
        ));
    }
}
