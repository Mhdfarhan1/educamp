<!-- Desktop Sidebar -->
<aside class="flex-col bg-white text-gray-800 shadow-2xl w-64 md:flex hidden sidebar-animate">
    <!-- Logo -->
    <div class="flex items-center justify-center h-20 border-b border-gray-200 bg-white">
        <div class="w-16 h-16 rounded-xl flex items-center justify-center ring-4 ring-white shadow-lg">
            <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="Logo"
                class="w-14 h-14 object-contain rounded-full">
        </div>
        <span
            class="ml-3 text-2xl font-bold bg-gradient-to-r from-blue-500 to-purple-500 bg-clip-text text-transparent">EduChamp</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
           {{ request()->routeIs('admin.dashboard') ? 'active bg-blue-100/50 text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50' }}">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
        </a>

        <!-- [PEMBATAS DENGAN TEKS] -->
        <div class="px-4 pt-4 pb-2 flex items-center">
            <span class="flex-shrink-0 text-xs font-semibold text-gray-400 uppercase pr-3">Manajemen</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- Kelompok Manajemen -->
        <a href="{{ route('admin.panitia.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300">
            <i class="fas fa-users w-5"></i>
            <span>Akun Panitia</span>
        </a>
        <a href="{{ route('admin.lomba.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
           {{ request()->routeIs('admin.lomba.*') ? 'active bg-blue-100/50 text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50' }}">
            <i class="fas fa-trophy w-5"></i>
            <span>Data Lomba</span>
        </a>
        <a href="{{ route('admin.countdown.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('admin.countdown.*') ? 'active bg-blue-100/50 text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50' }}">
            <i class="fas fa-clock w-5"></i>
            <span>Set Waktu</span>
        </a>

        <a href="{{ route('admin.peserta.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('admin.peserta.*') ? 'active bg-blue-100/50 text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50' }}">
            <i class="fas fa-users w-5"></i>
            <span>Akun Peserta</span>
        </a>



        <!-- [PEMBATAS DENGAN TEKS] -->
        <div class="px-4 pt-4 pb-2 flex items-center">
            <span class="flex-shrink-0 text-xs font-semibold text-gray-400 uppercase pr-3">Lainnya</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- Kelompok Fitur Lomba -->
        <a href="#"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300">
            <i class="fas fa-calendar-alt w-5"></i>
            <span>Jadwal Lomba</span>
        </a>
        <a href="#"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300">
            <i class="fas fa-award w-5"></i> <!-- Icon diganti menjadi award -->
            <span>Pemenang</span>
        </a>
    </nav>

    <!-- User Profile & Logout -->
    <div class="px-4 py-4 bg-white border-t border-gray-200">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center gap-2">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Sidebar & Overlay -->
<aside id="mobile-sidebar"
    class="fixed top-0 left-0 w-64 h-full bg-white text-gray-800 shadow-2xl transform -translate-x-full transition-transform duration-300 z-50 md:hidden">

    <!-- Logo -->
    <div class="flex items-center justify-between h-20 px-4 border-b border-gray-200">
        <div class="flex items-center gap-2">
            <div
                class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="Logo"
                    class="w-10 h-10 object-contain rounded-full">
            </div>
            <span
                class="text-xl font-bold bg-gradient-to-r from-blue-500 to-purple-500 bg-clip-text text-transparent">EduChamp</span>
        </div>
        <button id="mobile-close-btn" class="p-2 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="px-4 py-6 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('admin.dashboard') ? 'active bg-blue-100/50 text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50' }}">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
        </a>

        <!-- [PEMBATAS DENGAN TEKS] -->
        <div class="px-4 pt-4 pb-2 flex items-center">
            <span class="flex-shrink-0 text-xs font-semibold text-gray-400 uppercase pr-3">Manajemen</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- Kelompok Manajemen -->
        <a href="{{ route('admin.panitia.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300">
            <i class="fas fa-users w-5"></i>
            <span>Akun Panitia</span>
        </a>
        <a href="{{ route('admin.lomba.index') }}"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
           {{ request()->routeIs('admin.lomba.*') ? 'active bg-blue-100/50 text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50' }}">
            <i class="fas fa-trophy w-5"></i>
            <span>Data Lomba</span>
        </a>

        <!-- [PEMBATAS DENGAN TEKS] -->
        <div class="px-4 pt-4 pb-2 flex items-center">
            <span class="flex-shrink-0 text-xs font-semibold text-gray-400 uppercase pr-3">Lainnya</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- Kelompok Fitur Lomba -->
        <a href="#"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300">
            <i class="fas fa-calendar-alt w-5"></i>
            <span>Jadwal Lomba</span>
        </a>
        <a href="#"
            class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300">
            <i class="fas fa-award w-5"></i> <!-- Icon diganti menjadi award -->
            <span>Pemenang</span>
        </a>
    </nav>
</aside>

<div id="mobile-overlay" class="hidden fixed inset-0 bg-black/50 z-40 md:hidden"></div>