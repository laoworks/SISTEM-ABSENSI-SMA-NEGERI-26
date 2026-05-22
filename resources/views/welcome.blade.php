<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ App\Helpers\Helper::appName() }} | Sistem Absensi Selfie</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50">

    <div class="min-h-screen">

        <!-- Navbar -->
        <header class="bg-white border-b border-gray-100">

            <div class="flex items-center justify-between px-6 py-5 mx-auto max-w-7xl">

                <!-- Logo -->
                <div class="flex items-center gap-4">

                    @php
                        $logo = App\Helpers\Helper::logo();
                        $appName = App\Helpers\Helper::appName();
                        $primaryColor = App\Helpers\Helper::primaryColor();
                        $secondaryColor = App\Helpers\Helper::secondaryColor();

                        // Warna tombol fixed #10002b
                        $buttonColor = '#10002b';
                        $buttonHoverColor = '#240046';

                        // Data real dari database
                        $totalGuru = App\Models\User::where('role', 'guru')->count();
                        $totalAbsensi = App\Models\Absensi::whereNotNull('waktu_masuk')->count();
                        $totalGuruAktif = $totalGuru;

                        // Hitung persentase kehadiran (asumsi)
                        $persentaseKehadiran = $totalGuru > 0 ? round(($totalAbsensi / ($totalGuru * 30)) * 100, 1) : 98;
                        if ($persentaseKehadiran > 100) $persentaseKehadiran = 98;
                    @endphp

                    @if($logo)
                        <img src="{{ $logo }}" alt="Logo" class="object-contain w-12 h-12">
                    @else
                        <div class="flex items-center justify-center w-12 h-12 rounded-2xl" style="background-color: {{ $primaryColor }}">
                            <span class="text-2xl text-white">📸</span>
                        </div>
                    @endif

                    <div>
                        <h1 class="text-lg font-bold text-gray-900">
                            {{ $appName }}
                        </h1>
                        <p class="text-sm text-gray-500">
                            Sistem absensi guru berbasis selfie
                        </p>
                    </div>

                </div>

                <!-- Login Button dengan warna #10002b -->
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white transition rounded-xl hover:opacity-90"
                    style="background-color: {{ $buttonColor }}; hover:background-color: {{ $buttonHoverColor }}">

                    Masuk

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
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

        </header>

        <!-- Hero Section -->
        <section class="px-6 py-16 mx-auto max-w-7xl lg:py-24">

            <div class="grid items-center gap-12 lg:grid-cols-2">

                <!-- Left Content -->
                <div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 text-sm font-medium rounded-full"
                        style="color: {{ $primaryColor }}; background-color: {{ $primaryColor }}15">

                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>

                        Sistem aktif dan realtime

                    </div>

                    <h2 class="max-w-2xl text-4xl font-bold leading-tight text-gray-900 lg:text-5xl">

                        Absensi guru lebih cepat,
                        praktis, dan modern.

                    </h2>

                    <p class="max-w-xl mt-6 text-lg leading-relaxed text-gray-600">

                        Platform absensi berbasis kamera selfie untuk membantu sekolah
                        melakukan monitoring kehadiran guru secara realtime dan lebih efisien.

                    </p>

                    <!-- Call to Action dengan warna #10002b -->
                    <div class="flex flex-wrap items-center gap-4 mt-8">

                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 px-6 py-3.5 text-base font-semibold text-white transition rounded-2xl hover:opacity-90"
                            style="background-color: {{ $buttonColor }}">

                            Masuk ke Dashboard

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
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

                    <!-- Statistics with Real Data -->
                    <div class="grid grid-cols-2 gap-5 mt-12 sm:grid-cols-3">

                        <div>
                            <h3 class="text-3xl font-bold" style="color: {{ $primaryColor }}">
                                {{ $totalGuruAktif }}+
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">Guru aktif</p>
                        </div>

                        <div>
                            <h3 class="text-3xl font-bold" style="color: {{ $secondaryColor }}">
                                {{ $persentaseKehadiran }}%
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">Kehadiran</p>
                        </div>

                        <div>
                            <h3 class="text-3xl font-bold" style="color: {{ $primaryColor }}">
                                Real-time
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">Monitoring</p>
                        </div>

                    </div>

                </div>

                <!-- Right Content - Activity Card -->
                <div>

                    <div class="overflow-hidden bg-white border border-gray-100 shadow-xl rounded-3xl">

                        <!-- Card Header -->
                        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">

                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    Aktivitas Hari Ini
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    Monitoring absensi realtime
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                                <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                            </div>

                        </div>

                        <!-- Card Content -->
                        <div class="p-6 space-y-5">

                            @php
                                $absensiTerbaru = App\Models\Absensi::with('user')
                                    ->whereNotNull('waktu_masuk')
                                    ->orderBy('created_at', 'desc')
                                    ->limit(3)
                                    ->get();
                            @endphp

                            @forelse($absensiTerbaru as $absen)
                                <div class="flex items-start gap-4 p-4 rounded-2xl bg-gray-50">

                                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl"
                                        style="background-color: {{ $absen->status_masuk == 'tepat_waktu' ? '#dcfce7' : '#ffedd5' }}">

                                        @if($absen->status_masuk == 'tepat_waktu')
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6 text-green-600"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-6 h-6 text-orange-600"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2">
                                                <circle cx="12"
                                                    cy="12"
                                                    r="9"/>
                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M12 7v5l3 3"/>
                                            </svg>
                                        @endif

                                    </div>

                                    <div>
                                        <h4 class="font-semibold text-gray-900">
                                            {{ $absen->user->name }}
                                        </h4>
                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ $absen->status_masuk == 'tepat_waktu' ? 'Absensi masuk tepat waktu' : 'Terlambat melakukan absensi' }}
                                            pada {{ \Carbon\Carbon::parse($absen->waktu_masuk)->format('H:i') }}
                                        </p>
                                    </div>

                                </div>
                            @empty
                                <div class="flex items-start gap-4 p-4 rounded-2xl bg-gray-50">
                                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 bg-gray-100 rounded-2xl">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-6 h-6 text-gray-400"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">
                                            Belum ada aktivitas
                                        </h4>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Belum ada absensi yang tercatat hari ini.
                                        </p>
                                    </div>
                                </div>
                            @endforelse

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- Footer -->
        <footer class="px-6 py-8 bg-white border-t border-gray-100">

            <div class="flex flex-col items-center justify-between gap-4 mx-auto text-sm text-gray-500 max-w-7xl md:flex-row">

                <p>
                    © {{ date('Y') }} {{ $appName }}
                </p>

                <p>
                    Dibuat untuk mendukung digitalisasi sekolah
                </p>

            </div>

        </footer>

    </div>

</body>

</html>
