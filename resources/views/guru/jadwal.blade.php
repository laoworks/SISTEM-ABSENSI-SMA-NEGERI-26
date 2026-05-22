<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <!-- Header -->
        <div class="bg-white border-b border-gray-100">

            <div class="px-6 py-6 mx-auto max-w-7xl">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>

                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                            Jadwal Mengajar Saya
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Informasi jadwal mengajar guru secara realtime.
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

            <!-- Info Card -->
            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                <div class="p-6">

                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                        <!-- Hari -->
                        <div class="flex items-start gap-4">

                            <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 bg-gradient-to-br from-[#240046] to-[#3c096c] shadow-lg shadow-[#3c096c]/20">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="text-white w-7 h-7"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2.2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="text-lg font-semibold text-gray-900">
                                    {{ $hariIni }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    Total jam mengajar:
                                    <span class="font-semibold text-gray-700">
                                        {{ number_format($totalJamMingguan, 2) }} jam / minggu
                                    </span>
                                </p>

                            </div>

                        </div>

                        <!-- Status -->
                        <div>

                            @if($jadwalHariIni->count() > 0)

                                <div class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-green-700 border border-green-100 bg-green-50">

                                    <div class="w-2.5 h-2.5 bg-green-500"></div>

                                    {{ $jadwalHariIni->count() }} jadwal hari ini

                                </div>

                            @else

                                <div class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-yellow-700 border border-yellow-100 bg-yellow-50">

                                    <div class="w-2.5 h-2.5 bg-yellow-500"></div>

                                    Tidak ada jadwal hari ini

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <!-- Jadwal -->
            <div class="space-y-6">

                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)

                    @php
                        $jadwalHari = $jadwal->where('hari', $hari);
                    @endphp

                    @if($jadwalHari->count() > 0)

                        <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                            <!-- Header Hari -->
                            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">

                                <div class="flex items-center gap-3">

                                    <div class="flex items-center justify-center w-11 h-11
                                        {{ $hari == $hariIni
                                            ? 'bg-gradient-to-br from-[#240046] to-[#3c096c] shadow-md shadow-[#3c096c]/20'
                                            : 'bg-gray-100' }}">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-5 h-5 {{ $hari == $hariIni ? 'text-white' : 'text-gray-600' }}"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2.2">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M8 7V3m8 4V3m-9 8h10m-2 8H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                                        </svg>

                                    </div>

                                    <div>

                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $hari }}
                                        </h3>

                                        @if($hari == $hariIni)
                                            <p class="text-sm text-[#10002b] font-semibold">
                                                Hari Ini
                                            </p>
                                        @endif

                                    </div>

                                </div>

                                <div class="text-sm font-medium text-gray-400">
                                    {{ $jadwalHari->count() }} Jadwal
                                </div>

                            </div>

                            <!-- Table -->
                            <div class="overflow-x-auto">

                                <table class="min-w-full">

                                    <thead class="bg-gray-50">

                                        <tr>

                                            <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                                Jam
                                            </th>

                                            <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                                Kelas
                                            </th>

                                            <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">
                                                Mata Pelajaran
                                            </th>

                                            <th class="px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-500 uppercase">
                                                Durasi
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody class="divide-y divide-gray-100">

                                        @foreach($jadwalHari as $j)

                                            @php
                                                $start = \Carbon\Carbon::parse($j->jam_mulai);
                                                $end = \Carbon\Carbon::parse($j->jam_selesai);

                                                $durasi = $end->diffInMinutes($start) / 60;

                                                $durasiFormatted = number_format($durasi, 2);
                                            @endphp

                                            <tr class="transition duration-200 hover:bg-gray-50">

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
                                                                    d="M12 8v4l3 3"/>

                                                                <path stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M12 22C17.523 22 22 17.523 22 12S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                                                            </svg>

                                                        </div>

                                                        <div>

                                                            <p class="font-semibold text-gray-900">
                                                                {{ $start->format('H:i') }}
                                                            </p>

                                                            <p class="text-sm text-gray-500">
                                                                sampai {{ $end->format('H:i') }}
                                                            </p>

                                                        </div>

                                                    </div>

                                                </td>

                                                <td class="px-6 py-5">

                                                    <div class="font-medium text-gray-900">
                                                        {{ $j->kelas->nama_kelas }}
                                                    </div>

                                                </td>

                                                <td class="px-6 py-5">

                                                    <div class="text-gray-700">
                                                        {{ $j->mapel->nama_mapel }}
                                                    </div>

                                                </td>

                                                <td class="px-6 py-5 text-center">

                                                    <span class="inline-flex items-center px-3 py-1 text-sm font-semibold text-[#10002b] bg-[#10002b]/10">
                                                        {{ $durasiFormatted }} jam
                                                    </span>

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    @endif

                @endforeach

            </div>

            <!-- Empty -->
            @if($jadwal->count() == 0)

                <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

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
                                    d="M8 7V3m8 4V3m-9 8h10"/>
                            </svg>

                        </div>

                        <h3 class="text-xl font-semibold text-gray-900">
                            Belum Ada Jadwal
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Silakan hubungi admin untuk menambahkan jadwal mengajar.
                        </p>

                    </div>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
