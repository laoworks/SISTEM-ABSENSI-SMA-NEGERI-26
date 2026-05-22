<!-- Sidebar Layout -->
<div class="flex h-screen bg-gray-50">

    <!-- Sidebar -->
    <div
        class="fixed inset-y-0 left-0 z-30 transition-transform duration-300 ease-in-out -translate-x-full bg-white border-r border-gray-200 shadow-sm w-72 lg:relative lg:translate-x-0"
        id="sidebar"
    >

        <div class="flex flex-col h-full">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200">

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

                    @php
                        $logo = App\Helpers\Helper::logo();
                        $appName = App\Helpers\Helper::appName();
                    @endphp

                    @if($logo)

                        <img
                            src="{{ $logo }}"
                            alt="Logo"
                            class="object-cover w-11 h-11"
                        >

                    @else

                        <div class="flex items-center justify-center w-11 h-11 text-white shadow-sm bg-[#10002b]">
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
                        </div>

                    @endif

                    <div>
                        <h2 class="text-base font-semibold tracking-tight text-gray-900">
                            {{ $appName }}
                        </h2>

                        <p class="text-xs text-gray-400">
                            Teacher Dashboard
                        </p>
                    </div>

                </a>

                <!-- Close -->
                <button
                    onclick="toggleSidebar()"
                    class="transition lg:hidden text-gray-400 hover:text-[#10002b]"
                >

                    <svg class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                </button>

            </div>

            <!-- User -->
            <div class="px-5 py-5 border-b border-gray-200">

                <div class="flex items-center gap-3">

                    <div class="relative shrink-0">

                        @if(auth()->user()->foto_profil)

                            <img
                                src="{{ Storage::url(auth()->user()->foto_profil) }}"
                                alt="{{ auth()->user()->name }}"
                                class="object-cover w-12 h-12"
                            >

                        @else

                            <div class="flex items-center justify-center w-12 h-12 text-sm font-semibold text-white bg-[#10002b]">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>

                        @endif

                        <!-- Online -->
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-400 border-2 border-white"></div>

                    </div>

                    <div class="flex-1 min-w-0">

                        <h3 class="text-sm font-semibold text-gray-900 truncate">
                            {{ auth()->user()->name }}
                        </h3>

                        <p class="mt-0.5 text-xs text-gray-400 truncate">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- Menu Navigation -->
            <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">

                <!-- Dashboard -->
                <a
                    href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 group
                    {{ request()->routeIs('dashboard')
                        ? 'bg-[#10002b]/5 text-[#10002b]'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-[#10002b]' }}"
                >

                    <div class="flex items-center justify-center w-10 h-10
                    {{ request()->routeIs('dashboard')
                        ? 'bg-[#10002b] text-white'
                        : 'bg-gray-100 text-gray-500 group-hover:bg-[#10002b]/10 group-hover:text-[#10002b]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>

                    </div>

                    <span>Dashboard</span>

                </a>

                <!-- Absensi Selfie -->
                <a
                    href="{{ route('absensi.index') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 group
                    {{ request()->routeIs('absensi.index')
                        ? 'bg-[#10002b]/5 text-[#10002b]'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-[#10002b]' }}"
                >

                    <div class="flex items-center justify-center w-10 h-10
                    {{ request()->routeIs('absensi.index')
                        ? 'bg-[#10002b] text-white'
                        : 'bg-gray-100 text-gray-500 group-hover:bg-[#10002b]/10 group-hover:text-[#10002b]' }}">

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

                    </div>

                    <span>Absensi Selfie</span>

                </a>

                <!-- Riwayat Absensi -->
                <a
                    href="{{ route('riwayat') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 group
                    {{ request()->routeIs('riwayat')
                        ? 'bg-[#10002b]/5 text-[#10002b]'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-[#10002b]' }}"
                >

                    <div class="flex items-center justify-center w-10 h-10
                    {{ request()->routeIs('riwayat')
                        ? 'bg-[#10002b] text-white'
                        : 'bg-gray-100 text-gray-500 group-hover:bg-[#10002b]/10 group-hover:text-[#10002b]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>

                    </div>

                    <span>Riwayat Absensi</span>

                </a>

                <!-- Jadwal Saya -->
                <a
                    href="{{ route('jadwal.saya') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 group
                    {{ request()->routeIs('jadwal.saya')
                        ? 'bg-[#10002b]/5 text-[#10002b]'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-[#10002b]' }}"
                >

                    <div class="flex items-center justify-center w-10 h-10
                    {{ request()->routeIs('jadwal.saya')
                        ? 'bg-[#10002b] text-white'
                        : 'bg-gray-100 text-gray-500 group-hover:bg-[#10002b]/10 group-hover:text-[#10002b]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>

                    </div>

                    <span>Jadwal Saya</span>

                </a>

                <!-- Separator -->
                <div class="my-4 border-t border-gray-200"></div>

                <!-- Profile Settings -->
                <a
                    href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 group
                    {{ request()->routeIs('profile.edit')
                        ? 'bg-[#10002b]/5 text-[#10002b]'
                        : 'text-gray-600 hover:bg-gray-100 hover:text-[#10002b]' }}"
                >

                    <div class="flex items-center justify-center w-10 h-10
                    {{ request()->routeIs('profile.edit')
                        ? 'bg-[#10002b] text-white'
                        : 'bg-gray-100 text-gray-500 group-hover:bg-[#10002b]/10 group-hover:text-[#10002b]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>

                    </div>

                    <span>Profile Saya</span>

                </a>

            </nav>

            <!-- Footer -->
            <div class="px-5 py-4 border-t border-gray-200">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="flex items-center justify-center w-full gap-3 px-4 py-3 text-sm font-medium text-red-500 transition-all duration-200 bg-red-50 hover:bg-red-100"
                    >

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>

                        Logout

                    </button>

                </form>

                <p class="mt-4 text-xs text-center text-gray-400">
                    © {{ date('Y') }} {{ App\Helpers\Helper::appName() }}
                </p>

            </div>

        </div>

    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto">

        <!-- Mobile Navbar -->
        <div class="sticky top-0 z-20 flex items-center justify-between px-5 py-4 bg-white border-b border-gray-200 lg:hidden">

            <button
                onclick="toggleSidebar()"
                class="text-gray-500 transition hover:text-[#10002b]"
            >

                <svg class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

            </button>

            <h2 class="text-sm font-semibold text-gray-900">
                Dashboard
            </h2>

            <div class="w-8 h-8 bg-[#10002b]/10"></div>

        </div>

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

    </div>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('-translate-x-full');
    }
</script>
