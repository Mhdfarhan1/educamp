@extends('panitia.layout.app')

@section('content')
    <main class="flex-1 p-4 md:p-6 overflow-y-auto">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">

            <!-- Card 1: Pendaftaran Menunggu Verifikasi -->
            <div
                class="fade-in-up bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium mb-1">Menunggu Verifikasi</p>
                        <h3 class="text-3xl font-bold mb-2">12</h3>
                        <p class="text-yellow-100 text-sm">Peserta baru</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-check text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Peserta Terverifikasi -->
            <div
                class="fade-in-up bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Peserta Terverifikasi</p>
                        <h3 class="text-3xl font-bold mb-2">128</h3>
                        <p class="text-blue-100 text-sm">Siap mengikuti lomba</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Card 3: Lomba Aktif -->
            <div
                class="fade-in-up bg-gradient-to-br from-green-600 to-green-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">Lomba Aktif</p>
                        <h3 class="text-3xl font-bold mb-2">5</h3>
                        <p class="text-green-100 text-sm">Sedang berlangsung</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-trophy text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Card 4: Laporan Nilai -->
            <div
                class="fade-in-up bg-gradient-to-br from-purple-600 to-purple-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-1">Laporan Nilai Masuk</p>
                        <h3 class="text-3xl font-bold mb-2">32</h3>
                        <p class="text-purple-100 text-sm">Sudah dinilai</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-alt text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Line Chart -->
            <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Statistik Pendaftaran</h3>
                        <p class="text-sm text-gray-500">Perkembangan peserta per bulan</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart -->
            <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Status Verifikasi</h3>
                        <p class="text-sm text-gray-500">Perbandingan peserta</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="verifyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Panitia</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-check text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Verifikasi Peserta</p>
                        <p class="text-xs text-gray-500">Panitia memverifikasi 5 peserta baru</p>
                    </div>
                    <span class="text-xs text-gray-400">10 min lalu</span>
                </div>

                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Jadwal Diubah</p>
                        <p class="text-xs text-gray-500">Lomba Sains dijadwalkan ulang</p>
                    </div>
                    <span class="text-xs text-gray-400">30 min lalu</span>
                </div>

                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-trophy text-purple-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Nilai Diinput</p>
                        <p class="text-xs text-gray-500">Hasil lomba debat telah dimasukkan</p>
                    </div>
                    <span class="text-xs text-gray-400">1 jam lalu</span>
                </div>
            </div>
        </div>

    </main>
@endsection