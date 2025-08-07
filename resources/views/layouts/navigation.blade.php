<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    {{-- START: Mengubah tautan logo berdasarkan peran pengguna --}}
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ url('/admin/dashboard') }}">
                            <img src="{{ asset('images/dpmptsp_kediri_bg.png') }}" alt="DPMPTSP Logo" class="block h-9 w-auto object-contain">
                        </a>
                    @elseif (Auth::user()->role === 'pegawai')
                        {{-- Untuk pegawai, arahkan ke dashboard default --}}
                        <a href="{{ route('dashboard') }}">
                            <img src="{{ asset('images/dpmptsp_kediri_bg.png') }}" alt="DPMPTSP Logo" class="block h-9 w-auto object-contain">
                        </a>
                    @else
                        {{-- Default jika peran tidak dikenali --}}
                        <a href="{{ route('dashboard') }}">
                            <img src="{{ asset('images/dpmptsp_kediri_bg.png') }}" alt="DPMPTSP Logo" class="block h-9 w-auto object-contain">
                        </a>
                    @endif
                    {{-- END: Mengubah tautan logo berdasarkan peran pengguna --}}
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                @if (Auth::user()->role === 'admin')
                    <x-nav-link :href="route('admin.absensiHariIni')" :active="request()->routeIs('admin.absensiHariIni')">
                        {{ __('Absensi Hari Ini') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/admin/rekap')" :active="request()->is('admin/rekap')">
                        {{ __('Rekap') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/admin/rekap-semua')" :active="request()->is('admin/rekap-semua')">
                        {{ __('Rekap Semua') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/admin/pegawai')" :active="request()->is('admin/pegawai')">
                        {{ __('Kelola Pegawai') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/admin/izin')" :active="request()->is('admin/izin')">
                        {{ __('Kelola Izin ') }}
                    </x-nav-link>
                @elseif (Auth::user()->role === 'pegawai')
                    <x-nav-link :href="url('/absensi')" :active="request()->is('absensi')">
                        {{ __('Absensi') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/absensi/rekap')" :active="request()->is('absensi/rekap')">
                        {{ __('Rekap Absensi Anda') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/izin')" :active="request()->is('izin')">
                        {{ __('Pengajuan Izin') }}
                    </x-nav-link>
                @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            {{-- START: Menghapus tautan Dashboard untuk pegawai di menu responsif --}}
            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif
            {{-- END: Menghapus tautan Dashboard untuk pegawai di menu responsif --}}

            {{-- Tambahkan tautan absensi dan izin untuk pegawai di menu responsif --}}
            @if (Auth::user()->role === 'pegawai')
                <x-responsive-nav-link :href="url('/absensi')" :active="request()->is('absensi')">
                    {{ __('Absensi') }}
                </x-responsive-nav-link>
                {{-- START: Menambahkan tautan Rekap Absensi Anda untuk pegawai di menu responsif --}}
                <x-responsive-nav-link :href="url('/absensi/rekap')" :active="request()->is('absensi/rekap')">
                    {{ __('Rekap Absensi Anda') }}
                </x-responsive-nav-link>
                {{-- END: Menambahkan tautan Rekap Absensi Anda untuk pegawai di menu responsif --}}
                <x-responsive-nav-link :href="url('/izin')" :active="request()->is('izin')">
                    {{ __('Pengajuan Izin') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
