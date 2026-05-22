<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        <!-- Header -->
        <div class="bg-white border-b border-gray-100">

            <div class="max-w-5xl px-6 py-6 mx-auto">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>

                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                            Absensi Selfie
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Sistem absensi realtime berbasis selfie camera.
                        </p>

                    </div>

                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 border border-[#10002b]/10 bg-[#10002b]/5">

                        <div class="w-2 h-2 bg-[#10002b] animate-pulse"></div>

                        <span class="text-sm font-medium text-[#10002b]">
                            Production Mode
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Content -->
        <div class="max-w-5xl px-6 py-8 mx-auto space-y-6">

            <!-- User Card -->
            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                <div class="flex flex-col gap-6 p-8 lg:flex-row lg:items-center">

                    <!-- Avatar -->
                    <div class="relative">

                        @if($dashboardLogo ?? false)

                            <img
                                src="{{ $dashboardLogo }}"
                                class="object-cover w-24 h-24 border border-gray-100 shadow-sm"
                                alt="Logo"
                            >

                        @elseif(auth()->user()->foto_profil)

                            <img
                                src="{{ Storage::url(auth()->user()->foto_profil) }}"
                                class="object-cover w-24 h-24 border border-gray-100 shadow-sm"
                                alt="Foto"
                            >

                        @else

                            <div class="flex items-center justify-center w-24 h-24 text-3xl font-bold text-white bg-[#10002b]">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>

                        @endif

                        <!-- Online -->
                        <div class="absolute w-5 h-5 bg-green-400 border-4 border-white bottom-1 right-1"></div>

                    </div>

                    <!-- User Info -->
                    <div class="flex-1">

                        <h2 class="text-2xl font-bold text-gray-900">
                            {{ auth()->user()->name }}
                        </h2>

                        <div class="mt-3 space-y-1">

                            <p class="text-sm text-gray-500">
                                NIP :
                                <span class="font-medium text-gray-700">
                                    {{ auth()->user()->nip }}
                                </span>
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ now()->format('H:i:s') }} WIB
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Main Card -->
            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm">

                <div class="p-8">

                    @if($absensiHariIni && $absensiHariIni->waktu_masuk && $absensiHariIni->waktu_pulang)

                        <!-- Success -->
                        <div class="p-6 border border-green-100 bg-green-50">

                            <div class="flex items-start gap-4">

                                <div class="flex items-center justify-center bg-green-100 w-14 h-14">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="text-green-600 w-7 h-7"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M5 13l4 4L19 7"/>
                                    </svg>

                                </div>

                                <div>

                                    <h3 class="text-lg font-semibold text-gray-900">
                                        Absensi Hari Ini Selesai
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-600">
                                        Anda sudah melakukan absen masuk dan pulang hari ini.
                                    </p>

                                </div>

                            </div>

                        </div>

                    @else

                        <!-- Camera -->
                        <div class="overflow-hidden border border-gray-200 shadow-sm">

                            <video
                                id="video"
                                class="w-full"
                                autoplay
                                playsinline
                                style="transform: scaleX(-1);"
                            ></video>

                            <canvas id="canvas" class="hidden"></canvas>

                        </div>

                        <!-- Action -->
                        <div class="grid grid-cols-1 gap-4 mt-6 md:grid-cols-2">

                            <button
                                id="captureBtn"
                                class="inline-flex items-center justify-center gap-2 px-5 py-4 text-sm font-semibold text-white transition-all duration-300 shadow-sm bg-[#10002b] hover:opacity-90"
                            >

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>

                                Ambil Foto Selfie

                            </button>

                        </div>

                        <!-- Preview -->
                        <div class="mt-8">

                            <div class="flex items-center gap-2 mb-4">

                                <div class="w-2 h-2 bg-[#10002b]"></div>

                                <h3 class="text-sm font-semibold tracking-wide text-gray-700 uppercase">
                                    Preview Foto
                                </h3>

                            </div>

                            <img
                                id="preview"
                                class="hidden object-cover w-56 h-56 border border-gray-200 shadow-sm"
                            >

                        </div>

                        <!-- Submit -->
                        <div class="grid grid-cols-1 gap-4 mt-8 md:grid-cols-2">

                            @if($bisaAbsenMasuk)

                                <button
                                    id="submitMasukBtn"
                                    disabled
                                    class="inline-flex items-center justify-center gap-2 px-5 py-4 text-sm font-semibold text-white transition-all duration-300 bg-green-500 shadow-sm hover:bg-green-600 disabled:opacity-50"
                                >

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M5 13l4 4L19 7"/>
                                    </svg>

                                    Absen Masuk

                                </button>

                            @endif

                            @if($bisaAbsenPulang)

                                <button
                                    id="submitPulangBtn"
                                    disabled
                                    class="inline-flex items-center justify-center gap-2 px-5 py-4 text-sm font-semibold text-white transition-all duration-300 bg-orange-500 shadow-sm hover:bg-orange-600 disabled:opacity-50"
                                >

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>

                                    Absen Pulang

                                </button>

                            @endif

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const preview = document.getElementById('preview');

        const captureBtn = document.getElementById('captureBtn');
        const submitMasukBtn = document.getElementById('submitMasukBtn');
        const submitPulangBtn = document.getElementById('submitPulangBtn');

        let capturedPhoto = null;

        /*
        |--------------------------------------------------------------------------
        | Camera
        |--------------------------------------------------------------------------
        */

        if (video) {

            navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user'
                }
            })

            .then(stream => {
                video.srcObject = stream;
            })

            .catch(error => {

                Swal.fire({
                    icon: 'error',
                    title: 'Kamera Tidak Tersedia',
                    text: error.message,
                    confirmButtonColor: '#10002b'
                });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Capture Selfie
        |--------------------------------------------------------------------------
        */

        if (captureBtn) {

            captureBtn.addEventListener('click', () => {

                const context = canvas.getContext('2d');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                // Mirror camera
                context.translate(canvas.width, 0);
                context.scale(-1, 1);

                context.drawImage(
                    video,
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );

                // Reset transform
                context.setTransform(1, 0, 0, 1, 0, 0);

                capturedPhoto = canvas.toDataURL('image/png');

                preview.src = capturedPhoto;

                preview.classList.remove('hidden');

                if (submitMasukBtn) {
                    submitMasukBtn.disabled = false;
                }

                if (submitPulangBtn) {
                    submitPulangBtn.disabled = false;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Foto Berhasil Diambil',
                    text: 'Selfie berhasil disimpan.',
                    confirmButtonColor: '#10002b'
                });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Submit Masuk
        |--------------------------------------------------------------------------
        */

        if (submitMasukBtn) {

            submitMasukBtn.addEventListener('click', () => {

                if (!capturedPhoto) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Foto Belum Ada',
                        text: 'Silakan ambil foto selfie terlebih dahulu.',
                        confirmButtonColor: '#10002b'
                    });

                    return;

                }

                Swal.fire({
                    title: 'Memproses...',
                    text: 'Menyimpan absensi masuk',
                    allowOutsideClick: false,

                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch('{{ route("absensi.masuk") }}', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },

                    body: JSON.stringify({
                        foto: capturedPhoto
                    })

                })

                .then(response => response.json())

                .then(data => {

                    if (data.success) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.message,
                            confirmButtonColor: '#10002b'
                        })

                        .then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: data.message,
                            confirmButtonColor: '#10002b'
                        });

                    }

                })

                .catch(error => {

                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: error.message,
                        confirmButtonColor: '#10002b'
                    });

                });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Submit Pulang
        |--------------------------------------------------------------------------
        */

        if (submitPulangBtn) {

            submitPulangBtn.addEventListener('click', () => {

                if (!capturedPhoto) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Foto Belum Ada',
                        text: 'Silakan ambil foto selfie terlebih dahulu.',
                        confirmButtonColor: '#10002b'
                    });

                    return;

                }

                Swal.fire({
                    title: 'Memproses...',
                    text: 'Menyimpan absensi pulang',
                    allowOutsideClick: false,

                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch('{{ route("absensi.pulang") }}', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },

                    body: JSON.stringify({
                        foto: capturedPhoto
                    })

                })

                .then(response => response.json())

                .then(data => {

                    if (data.success) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.message,
                            confirmButtonColor: '#10002b'
                        })

                        .then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: data.message,
                            confirmButtonColor: '#10002b'
                        });

                    }

                })

                .catch(error => {

                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: error.message,
                        confirmButtonColor: '#10002b'
                    });

                });

            });

        }

    </script>

</x-app-layout>
