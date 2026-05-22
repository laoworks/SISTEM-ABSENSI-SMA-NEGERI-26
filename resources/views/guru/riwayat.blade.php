<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <!-- Header -->
        <div class="bg-white border-b border-gray-100">

            <div class="px-6 py-6 mx-auto max-w-7xl">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>

                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                            Riwayat Absensi
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Rekap absensi guru secara realtime dan production ready.
                        </p>

                    </div>

                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 border border-[#10002b]/10 bg-[#10002b]/5">

                        <div class="w-2.5 h-2.5 bg-[#10002b] animate-pulse"></div>

                        <span class="text-sm font-semibold text-[#10002b]">
                            Production Mode
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Content -->
        <div class="px-6 py-8 mx-auto space-y-6 max-w-7xl">

            <!-- Statistik -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                <!-- Total Kehadiran -->
                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                    <div class="p-6">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Total Kehadiran
                                </p>

                                <h2 class="mt-3 text-4xl font-bold text-gray-900">
                                    {{ $totalKehadiran }}
                                </h2>

                            </div>

                            <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-[#240046] to-[#3c096c] shadow-lg shadow-[#3c096c]/20">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="text-white w-7 h-7"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2.2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M5 13l4 4L19 7"/>
                                </svg>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Terlambat -->
                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                    <div class="p-6">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Total Terlambat
                                </p>

                                <h2 class="mt-3 text-4xl font-bold text-gray-900">
                                    {{ $totalTerlambat }}
                                </h2>

                            </div>

                            <div class="flex items-center justify-center shadow-lg w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 shadow-red-500/20">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="text-white w-7 h-7"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2.2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 8v4m0 4h.01"/>

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 22C17.523 22 22 17.523 22 12S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                                </svg>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Bulan Ini -->
                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                    <div class="p-6">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Hadir Bulan Ini
                                </p>

                                <h2 class="mt-3 text-4xl font-bold text-gray-900">
                                    {{ $bulanIni }}
                                </h2>

                            </div>

                            <div class="flex items-center justify-center shadow-lg w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 shadow-green-500/20">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="text-white w-7 h-7"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2.2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10"/>

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Table -->
            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">

                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Data Riwayat Absensi
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Menampilkan seluruh riwayat absensi guru.
                        </p>

                    </div>

                </div>

                <!-- Table -->
                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Tanggal
                                </th>

                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Jam Masuk
                                </th>

                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Jam Pulang
                                </th>

                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Status Masuk
                                </th>

                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                    Status Pulang
                                </th>

                                <th class="px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                    Foto
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($absensi as $item)

                                <tr class="transition duration-200 hover:bg-gray-50">

                                    <!-- Tanggal -->
                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gradient-to-br from-[#240046] to-[#3c096c] shadow-md shadow-[#3c096c]/20">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-5 h-5 text-white"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="2.2">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M8 7V3m8 4V3m-9 8h10"/>

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>

                                            </div>

                                            <div>

                                                <p class="font-semibold text-gray-900">
                                                    {{ $item->tanggal->format('d/m/Y') }}
                                                </p>

                                            </div>

                                        </div>

                                    </td>

                                    <!-- Jam Masuk -->
                                    <td class="px-6 py-5">

                                        <span class="font-medium text-gray-700">

                                            {{ $item->waktu_masuk
                                                ? \Carbon\Carbon::parse($item->waktu_masuk)->format('H:i:s')
                                                : '-'
                                            }}

                                        </span>

                                    </td>

                                    <!-- Jam Pulang -->
                                    <td class="px-6 py-5">

                                        <span class="font-medium text-gray-700">

                                            {{ $item->waktu_pulang
                                                ? \Carbon\Carbon::parse($item->waktu_pulang)->format('H:i:s')
                                                : '-'
                                            }}

                                        </span>

                                    </td>

                                    <!-- Status Masuk -->
                                    <td class="px-6 py-5">

                                        @if($item->status_masuk == 'tepat_waktu')

                                            <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-semibold text-green-700 border border-green-100 bg-green-50">

                                                <div class="w-2.5 h-2.5 bg-green-500"></div>

                                                Tepat Waktu

                                            </span>

                                        @elseif($item->status_masuk == 'terlambat')

                                            <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-semibold text-red-700 border border-red-100 bg-red-50">

                                                <div class="w-2.5 h-2.5 bg-red-500"></div>

                                                Terlambat

                                            </span>

                                        @else

                                            <span class="inline-flex px-3 py-1 text-sm text-gray-500 bg-gray-100">
                                                -
                                            </span>

                                        @endif

                                    </td>

                                    <!-- Status Pulang -->
                                    <td class="px-6 py-5">

                                        @if($item->status_pulang == 'tepat_waktu')

                                            <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-semibold text-green-700 border border-green-100 bg-green-50">

                                                <div class="w-2.5 h-2.5 bg-green-500"></div>

                                                Tepat Waktu

                                            </span>

                                        @elseif($item->status_pulang == 'lebih_awal')

                                            <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-semibold text-orange-700 border border-orange-100 bg-orange-50">

                                                <div class="w-2.5 h-2.5 bg-orange-500"></div>

                                                Lebih Awal

                                            </span>

                                        @else

                                            <span class="inline-flex px-3 py-1 text-sm text-gray-500 bg-gray-100">
                                                -
                                            </span>

                                        @endif

                                    </td>

                                    <!-- Foto -->
                                    <td class="px-6 py-5 text-center">

                                        @if($item->foto_masuk)

                                            <a href="{{ Storage::url($item->foto_masuk) }}"
                                                target="_blank"
                                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold transition bg-[#10002b]/5 text-[#10002b] hover:bg-[#10002b]/10">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-4 h-4"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="2.2">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M15 12H9"/>

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M12 9v6"/>

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M12 22C17.523 22 22 17.523 22 12S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                                                </svg>

                                                Lihat Foto

                                            </a>

                                        @else

                                            <span class="text-gray-400">
                                                -
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6">

                                        <div class="flex flex-col items-center justify-center px-6 py-20 text-center">

                                            <div class="flex items-center justify-center w-20 h-20 mb-6 bg-gradient-to-br from-[#240046] to-[#3c096c] shadow-lg shadow-[#3c096c]/20">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-10 h-10 text-white"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="2.2">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>

                                            </div>

                                            <h3 class="text-xl font-semibold text-gray-900">
                                                Belum Ada Data Absensi
                                            </h3>

                                            <p class="mt-2 text-sm text-gray-500">
                                                Data riwayat absensi akan muncul di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="px-6 py-5 border-t border-gray-100">

                    {{ $absensi->links() }}

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
