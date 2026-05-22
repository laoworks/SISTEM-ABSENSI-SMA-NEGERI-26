<x-app-layout>

    <div class="min-h-screen bg-[#f8f8fc]">

        <!-- Header -->
        <div class="bg-white border-b border-[#10002b]/10">

            <div class="px-6 py-6 mx-auto max-w-7xl lg:px-8">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>

                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                            Dashboard Guru
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Monitoring absensi dan aktivitas guru secara realtime.
                        </p>

                    </div>

                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 border border-[#10002b]/10 bg-[#10002b]/5">

                        <div class="w-2.5 h-2.5 bg-green-500 animate-pulse"></div>

                        <span class="text-sm font-semibold text-[#10002b]">
                            Production Mode
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Content -->
        <div class="px-6 py-8 mx-auto space-y-8 max-w-7xl lg:px-8">

            <!-- Welcome Card dengan Logo dari Database -->
            <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10">

                <div class="flex flex-col gap-8 p-8 lg:flex-row lg:items-center lg:justify-between">

                    <!-- Left - Logo & User Info -->
                    <div class="flex items-center gap-5">

                        <!-- Logo dari Database -->
                        <div class="relative">

                            @php
                                $logo = App\Helpers\Helper::logoDashboard();
                                $appName = App\Helpers\Helper::appName();
                                $primaryColor = App\Helpers\Helper::primaryColor();
                            @endphp

                            @if($logo)

                                <img
                                    src="{{ asset($logo) }}"
                                    class="object-cover w-24 h-24 border-4 border-white shadow-lg shadow-[#10002b]/10"
                                    alt="Logo Aplikasi"
                                >

                            @elseif(auth()->user()->foto_profil)

                                <img
                                    src="{{ Storage::url(auth()->user()->foto_profil) }}"
                                    class="object-cover w-24 h-24 border-4 border-white shadow-lg shadow-[#10002b]/10"
                                    alt="Foto Profil"
                                >

                            @else

                                <div class="flex items-center justify-center w-24 h-24 text-3xl font-bold text-white shadow-lg bg-gradient-to-br from-[#10002b] to-[#240046] shadow-[#10002b]/20">

                                    {{ substr(auth()->user()->name, 0, 1) }}

                                </div>

                            @endif

                            <!-- Online Status -->
                            <div class="absolute w-5 h-5 bg-green-500 border-4 border-white bottom-1 right-1"></div>

                        </div>

                        <!-- User Info -->
                        <div>

                            <h2 class="text-2xl font-bold text-gray-900">
                                Selamat datang, {{ auth()->user()->name }}
                            </h2>

                            <div class="mt-3 space-y-2">

                                <p class="text-sm text-gray-500">
                                    NIP : <span class="font-semibold text-gray-700">{{ auth()->user()->nip }}</span>
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                </p>

                                <!-- Logo Kecil + Nama Aplikasi dari Database -->
                                <div class="inline-flex items-center gap-2 px-3 py-1 mt-2 bg-[#10002b]/5">

                                    @if($logo)
                                        <img src="{{ asset($logo) }}" class="w-5 h-5" alt="Logo">
                                    @else
                                        <div class="flex items-center justify-center w-5 h-5 bg-[#10002b]">
                                            <span class="text-[10px] text-white">📸</span>
                                        </div>
                                    @endif

                                    <span class="text-xs font-semibold text-[#10002b]">{{ $appName }}</span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Right - Action Button -->
                    <div>

                        <a
                            href="{{ route('absensi.index') }}"
                            class="inline-flex items-center gap-3 px-6 py-3.5 text-sm font-semibold text-white transition-all duration-300 bg-gradient-to-r from-[#10002b] to-[#240046] hover:scale-[1.02] hover:shadow-xl hover:shadow-[#10002b]/20"
                        >

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 2h2a2 2 0 002-2V8a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />

                            </svg>

                            Absen Sekarang

                        </a>

                    </div>

                </div>

            </div>

            <!-- Status Card -->
            <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10">

                <div class="p-8">

                    <!-- Header -->
                    <div class="flex items-start gap-4 mb-8">

                        <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 bg-[#10002b]/5">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7 text-[#10002b]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                            </svg>

                        </div>

                        <div>

                            <h3 class="text-xl font-bold text-gray-900">
                                Status Absensi Hari Ini
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Informasi absensi guru secara realtime.
                            </p>

                        </div>

                    </div>

                    @if($absensiHariIni)

                        <!-- Sudah Absen -->
                        <div class="p-6 border border-green-100 bg-green-50">

                            <div class="flex items-start gap-5">

                                <div class="flex items-center justify-center flex-shrink-0 bg-green-100 w-14 h-14">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="text-green-600 w-7 h-7"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 13l4 4L19 7"/>

                                    </svg>

                                </div>

                                <div class="flex-1">

                                    <h4 class="text-lg font-semibold text-gray-900">
                                        Absensi berhasil dilakukan
                                    </h4>

                                    <p class="mt-2 text-sm leading-relaxed text-gray-600">

                                        Anda sudah melakukan absensi masuk pada pukul
                                        <span class="font-semibold text-gray-800">
                                            {{ \Carbon\Carbon::parse($absensiHariIni->waktu_masuk)->format('H:i:s') }}
                                        </span>

                                    </p>

                                    <div class="mt-4">

                                        @if($absensiHariIni->status_masuk == 'tepat_waktu')

                                            <span class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-green-700 bg-green-100">

                                                <div class="w-2 h-2 bg-green-500"></div>

                                                Tepat Waktu

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-orange-700 bg-orange-100">

                                                <div class="w-2 h-2 bg-orange-500"></div>

                                                Terlambat

                                            </span>

                                        @endif

                                    </div>

                                    @if($absensiHariIni->waktu_pulang)

                                        <div class="pt-4 mt-4 border-t border-green-200">

                                            <div class="flex items-start gap-5">

                                                <div class="flex items-center justify-center flex-shrink-0 bg-green-100 w-14 h-14">

                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="text-green-600 w-7 h-7"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="2">

                                                        <path stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>

                                                    </svg>

                                                </div>

                                                <div class="flex-1">

                                                    <h4 class="text-lg font-semibold text-gray-900">
                                                        Absensi Pulang
                                                    </h4>

                                                    <p class="mt-2 text-sm leading-relaxed text-gray-600">

                                                        Anda sudah melakukan absensi pulang pada pukul
                                                        <span class="font-semibold text-gray-800">
                                                            {{ \Carbon\Carbon::parse($absensiHariIni->waktu_pulang)->format('H:i:s') }}
                                                        </span>

                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    @else

                                        <div class="pt-4 mt-4 border-t border-green-200">

                                            <div class="flex items-start gap-5">

                                                <div class="flex items-center justify-center flex-shrink-0 bg-yellow-100 w-14 h-14">

                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="text-yellow-600 w-7 h-7"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="2">

                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M12 7v5l3 3"/>

                                                    </svg>

                                                </div>

                                                <div class="flex-1">

                                                    <h4 class="text-lg font-semibold text-gray-900">
                                                        Belum Absen Pulang
                                                    </h4>

                                                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                                                        Anda belum melakukan absensi pulang hari ini.
                                                        Absen pulang tersedia mulai pukul 13:00 - 16:00 WIB.
                                                    </p>

                                                    <a
                                                        href="{{ route('absensi.index') }}"
                                                        class="inline-flex items-center gap-2 px-5 py-3 mt-5 text-sm font-semibold text-white transition-all duration-300 bg-gradient-to-r from-[#10002b] to-[#240046] hover:shadow-lg hover:shadow-[#10002b]/20"
                                                    >

                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="w-5 h-5"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="2">

                                                            <path stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M12 4v16m8-8H4"/>

                                                        </svg>

                                                        Absen Pulang Sekarang

                                                    </a>

                                                </div>

                                            </div>

                                        </div>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @else

                        <!-- Belum Absen -->
                        <div class="p-6 border border-red-100 bg-red-50">

                            <div class="flex items-start gap-5">

                                <div class="flex items-center justify-center flex-shrink-0 bg-red-100 w-14 h-14">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="text-red-600 w-7 h-7"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12"/>

                                    </svg>

                                </div>

                                <div class="flex-1">

                                    <h4 class="text-lg font-semibold text-gray-900">
                                        Belum melakukan absensi
                                    </h4>

                                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                                        Anda belum melakukan absensi hari ini.
                                        Silakan lakukan absensi untuk melanjutkan aktivitas.
                                    </p>

                                    <a
                                        href="{{ route('absensi.index') }}"
                                        class="inline-flex items-center gap-2 px-5 py-3 mt-5 text-sm font-semibold text-white transition-all duration-300 bg-gradient-to-r from-[#10002b] to-[#240046] hover:shadow-lg hover:shadow-[#10002b]/20"
                                    >

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-5 h-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 4v16m8-8H4"/>

                                        </svg>

                                        Absen Sekarang

                                    </a>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

            <!-- Statistik Card Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">

                <!-- Total Kehadiran -->
                <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10 group hover:shadow-md transition-all duration-300">

                    <div class="p-6">

                        <div class="flex items-center justify-between mb-4">

                            <div class="flex items-center justify-center w-12 h-12 bg-[#10002b]/5">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6 text-[#10002b]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                                </svg>

                            </div>

                            <span class="text-xs text-gray-400">Total</span>

                        </div>

                        <h3 class="text-3xl font-bold text-gray-900">{{ $totalHadir }}</h3>

                        <p class="mt-1 text-sm text-gray-500">Total Kehadiran</p>

                        <div class="mt-4 h-1.5 bg-gray-100 overflow-hidden">

                            <div class="h-full bg-gradient-to-r from-[#10002b] to-[#240046]" style="width: {{ min(100, ($totalHadir / 30) * 100) }}%"></div>

                        </div>

                    </div>

                </div>

                <!-- Total Terlambat -->
                <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10 group hover:shadow-md transition-all duration-300">

                    <div class="p-6">

                        <div class="flex items-center justify-between mb-4">

                            <div class="flex items-center justify-center w-12 h-12 bg-red-50">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6 text-red-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 7v5l3 3"/>

                                </svg>

                            </div>

                            <span class="text-xs text-gray-400">Kali</span>

                        </div>

                        <h3 class="text-3xl font-bold text-gray-900">{{ $totalTerlambat }}</h3>

                        <p class="mt-1 text-sm text-gray-500">Total Terlambat</p>

                        <div class="mt-4 h-1.5 bg-gray-100 overflow-hidden">

                            <div class="h-full bg-red-500" style="width: {{ min(100, ($totalTerlambat / 30) * 100) }}%"></div>

                        </div>

                    </div>

                </div>

                <!-- Hadir Bulan Ini -->
                <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10 group hover:shadow-md transition-all duration-300">

                    <div class="p-6">

                        <div class="flex items-center justify-between mb-4">

                            <div class="flex items-center justify-center w-12 h-12 bg-green-50">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6 text-green-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 5l7 7-7 7"/>

                                </svg>

                            </div>

                            <span class="text-xs text-gray-400">Bulan {{ $bulanIni }}</span>

                        </div>

                        <h3 class="text-3xl font-bold text-gray-900">{{ $hadirBulanIni }}</h3>

                        <p class="mt-1 text-sm text-gray-500">Hadir Bulan Ini</p>

                        <div class="mt-4 h-1.5 bg-gray-100 overflow-hidden">

                            <div class="h-full bg-green-500" style="width: {{ min(100, ($hadirBulanIni / 30) * 100) }}%"></div>

                        </div>

                    </div>

                </div>

                <!-- Tepat Waktu -->
                <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10 group hover:shadow-md transition-all duration-300">

                    <div class="p-6">

                        <div class="flex items-center justify-between mb-4">

                            <div class="flex items-center justify-center w-12 h-12 bg-[#10002b]/5">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-6 h-6 text-[#10002b]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>

                                </svg>

                            </div>

                            <span class="text-xs text-gray-400">Bulan ini</span>

                        </div>

                        <h3 class="text-3xl font-bold text-gray-900">{{ $tepatWaktuBulanIni }}</h3>

                        <p class="mt-1 text-sm text-gray-500">Tepat Waktu</p>

                        <div class="mt-4 h-1.5 bg-gray-100 overflow-hidden">

                            <div class="h-full bg-[#10002b]" style="width: {{ min(100, ($tepatWaktuBulanIni / 30) * 100) }}%"></div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Jadwal Hari Ini -->
            <div class="overflow-hidden bg-white border shadow-sm border-[#10002b]/10">

                <div class="p-8">

                    <div class="flex items-start gap-4 mb-8">

                        <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 bg-[#10002b]/5">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7 text-[#10002b]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                            </svg>

                        </div>

                        <div>

                            <h3 class="text-xl font-bold text-gray-900">
                                Jadwal Mengajar Hari Ini
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Jadwal mata pelajaran yang akan diajarkan hari ini.
                            </p>

                        </div>

                        <a href="{{ route('jadwal.saya') }}" class="ml-auto text-sm font-semibold text-[#10002b] hover:underline">

                            Lihat Semua

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="inline-block w-4 h-4 ml-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 5l7 7-7 7"/>

                            </svg>

                        </a>

                    </div>

                    @php
                        $todayJadwal = App\Models\Jadwal::with(['kelas', 'mapel'])
                            ->where('guru_id', auth()->id())
                            ->where('hari', now()->locale('id')->dayName)
                            ->orderBy('jam_mulai', 'asc')
                            ->get();
                    @endphp

                    <div class="space-y-4">

                        @forelse($todayJadwal as $j)

                            <div class="flex items-center justify-between p-4 bg-gray-50">

                                <div class="flex items-center gap-4">

                                    <div class="text-center min-w-[80px]">

                                        <p class="text-xs font-bold text-[#10002b]">{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</p>

                                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</p>

                                    </div>

                                    <div>

                                        <h4 class="font-semibold text-gray-900">{{ $j->mapel->nama_mapel }}</h4>

                                        <p class="text-sm text-gray-500">{{ $j->kelas->nama_kelas }}</p>

                                    </div>

                                </div>

                                @php
                                    $now = \Carbon\Carbon::now();
                                    $start = \Carbon\Carbon::parse($j->jam_mulai);
                                    $end = \Carbon\Carbon::parse($j->jam_selesai);
                                @endphp

                                @if($now->between($start, $end))

                                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100">Sedang Berlangsung</span>

                                @elseif($now->lt($start))

                                    <span class="px-3 py-1 text-xs font-semibold text-gray-500 bg-gray-100">Akan Datang</span>

                                @else

                                    <span class="px-3 py-1 text-xs font-semibold text-gray-400 bg-gray-100">Selesai</span>

                                @endif

                            </div>

                        @empty

                            <div class="py-8 text-center">

                                <p class="text-gray-500">Tidak ada jadwal mengajar hari ini</p>

                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
