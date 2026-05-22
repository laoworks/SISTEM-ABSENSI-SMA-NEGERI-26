<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-2xl bg-[#f3f0ff]">
                <svg class="w-5 h-5 text-[#10002b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0112 20.055a12.083 12.083 0 01-6.16-9.477L12 14z" />
                </svg>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Edit Profil
                </h2>
                <p class="text-sm text-gray-500">
                    Kelola informasi akun dan keamanan profil Anda
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Alert -->
            @if(session('success'))
                <div class="flex items-start gap-3 p-4 mb-6 border border-green-100 rounded-2xl bg-green-50">
                    <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-green-100 rounded-xl">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <div>
                        <p class="font-semibold text-green-700">
                            Berhasil
                        </p>
                        <p class="text-sm text-green-600">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- Main Card -->
            <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-3xl">

                <!-- Header -->
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-4">

                        <!-- Avatar -->
                        <div class="relative">
                            @if($user->foto_profil)
                                <img
                                    src="{{ Storage::url($user->foto_profil) }}"
                                    class="object-cover w-20 h-20 border-4 border-white shadow rounded-2xl"
                                >
                            @else
                                <div class="flex items-center justify-center w-20 h-20 text-2xl font-bold text-[#10002b] bg-[#f3f0ff] rounded-2xl">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                        </div>

                        <!-- Info -->
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">
                                {{ $user->name }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $user->email }}
                            </p>

                            <div class="inline-flex items-center gap-2 px-3 py-1 mt-3 text-xs font-medium rounded-full bg-[#f3f0ff] text-[#10002b]">
                                <span class="w-2 h-2 rounded-full bg-[#10002b]"></span>
                                Guru Aktif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="p-6">
                    <form method="POST"
                          action="{{ route('profile.update') }}"
                          enctype="multipart/form-data"
                          class="space-y-6">

                        @csrf
                        @method('PATCH')

                        <!-- Nama -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="w-full px-4 py-3 transition border border-gray-200 outline-none rounded-2xl focus:ring-4 focus:ring-[#10002b]/10 focus:border-[#10002b]"
                                placeholder="Masukkan nama lengkap">

                            @error('name')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">
                                Email
                            </label>

                            <input
                                type="email"
                                value="{{ $user->email }}"
                                readonly
                                disabled
                                class="w-full px-4 py-3 text-gray-500 border border-gray-200 cursor-not-allowed bg-gray-50 rounded-2xl">
                        </div>

                        <!-- Upload Foto -->
                        <div>
                            <label class="block mb-3 text-sm font-medium text-gray-700">
                                Foto Profil
                            </label>

                            <div class="flex items-center gap-4">

                                @if($user->foto_profil)
                                    <img
                                        src="{{ Storage::url($user->foto_profil) }}"
                                        class="object-cover w-20 h-20 border border-gray-200 rounded-2xl">
                                @else
                                    <div class="flex items-center justify-center w-20 h-20 text-2xl font-bold text-[#10002b] bg-[#f3f0ff] rounded-2xl">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="flex-1">
                                    <input
                                        type="file"
                                        name="foto_profil"
                                        accept="image/*"
                                        class="block w-full text-sm text-gray-500
                                            file:mr-4
                                            file:py-3
                                            file:px-5
                                            file:rounded-2xl
                                            file:border-0
                                            file:text-sm
                                            file:font-medium
                                            file:bg-[#f3f0ff]
                                            file:text-[#10002b]
                                            hover:file:bg-[#ede9fe]">

                                    <p class="mt-2 text-xs text-gray-400">
                                        PNG, JPG maksimal 2MB
                                    </p>
                                </div>
                            </div>

                            @error('foto_profil')
                                <p class="mt-2 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <!-- Password -->
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-700">
                                    Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="w-full px-4 py-3 transition border border-gray-200 outline-none rounded-2xl focus:ring-4 focus:ring-[#10002b]/10 focus:border-[#10002b]"
                                    placeholder="Kosongkan jika tidak diubah">

                                @error('password')
                                    <p class="mt-2 text-sm text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Konfirmasi -->
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-700">
                                    Konfirmasi Password
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="w-full px-4 py-3 transition border border-gray-200 outline-none rounded-2xl focus:ring-4 focus:ring-[#10002b]/10 focus:border-[#10002b]"
                                    placeholder="Ulangi password baru">
                            </div>

                        </div>

                        <!-- Action -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">



                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 text-sm font-medium text-white transition rounded-2xl bg-[#10002b] hover:bg-[#240046] shadow-lg shadow-[#10002b]/20">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>

                                Update Profil
                            </button>

                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
