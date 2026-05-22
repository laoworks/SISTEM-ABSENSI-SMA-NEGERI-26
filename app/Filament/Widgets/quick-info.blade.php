<div class="p-4 bg-white rounded-lg shadow">
    <h3 class="mb-3 text-lg font-semibold text-gray-800">ℹ️ Informasi Cepat</h3>

    <div class="space-y-3">
        <div class="flex items-center justify-between p-2 rounded-lg bg-green-50">
            <span class="text-sm text-gray-600">✅ Sudah Absen Hari Ini</span>
            <span class="font-bold text-green-600">{{ $sudahAbsen ?? 0 }} / {{ $totalGuru ?? 0 }}</span>
        </div>

        <div class="flex items-center justify-between p-2 rounded-lg bg-red-50">
            <span class="text-sm text-gray-600">❌ Belum Absen Hari Ini</span>
            <span class="font-bold text-red-600">{{ $belumAbsen ?? 0 }}</span>
        </div>

        <div class="flex items-center justify-between p-2 rounded-lg bg-yellow-50">
            <span class="text-sm text-gray-600">⚠️ Terlambat Hari Ini</span>
            <span class="font-bold text-yellow-600">{{ $terlambat ?? 0 }}</span>
        </div>
    </div>

    <div class="pt-3 mt-4 border-t border-gray-200">
        <div class="flex justify-between mb-1 text-xs text-gray-500">
            <span>Persentase Kehadiran</span>
            <span>{{ $persentase ?? 0 }}%</span>
        </div>
        <div class="w-full h-2 bg-gray-200 rounded-full">
            <div class="h-2 bg-green-500 rounded-full" style="width: {{ $persentase ?? 0 }}%"></div>
        </div>
    </div>
</div>
