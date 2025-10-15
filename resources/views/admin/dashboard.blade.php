@extends('layouts.app')

@section('content')
<main class="flex-1 p-4 md:p-6 overflow-y-auto">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
        <!-- Card 1 -->
        <div class="fade-in-up bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300" style="animation-delay: 0.1s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium mb-1">Total Siswa</p>
                    <h3 class="text-3xl font-bold mb-2">3</h3>
                    <div class="flex items-center gap-1 text-sm">
                        <i class="fas fa-arrow-up"></i>
                        <span class="font-semibold">12%</span>
                        <span class="text-blue-100">vs last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="fade-in-up bg-gradient-to-br from-green-600 to-green-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300" style="animation-delay: 0.2s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium mb-1">Lomba Aktif</p>
                    <h3 class="text-3xl font-bold mb-2">24</h3>
                    <div class="flex items-center gap-1 text-sm">
                        <i class="fas fa-arrow-up"></i>
                        <span class="font-semibold">8%</span>
                        <span class="text-green-100">vs last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="fade-in-up bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300" style="animation-delay: 0.3s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium mb-1">Total Pemenang</p>
                    <h3 class="text-3xl font-bold mb-2">156</h3>
                    <div class="flex items-center gap-1 text-sm">
                        <i class="fas fa-arrow-up"></i>
                        <span class="font-semibold">15%</span>
                        <span class="text-yellow-100">vs last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-trophy text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="fade-in-up bg-gradient-to-br from-purple-600 to-purple-700 rounded-2xl shadow-xl p-6 text-white transform hover:scale-105 transition-all duration-300" style="animation-delay: 0.4s">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium mb-1">Total Revenue</p>
                    <h3 class="text-3xl font-bold mb-2">Rp 45M</h3>
                    <div class="flex items-center gap-1 text-sm">
                        <i class="fas fa-arrow-up"></i>
                        <span class="font-semibold">22%</span>
                        <span class="text-purple-100">vs last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-dollar-sign text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Line Chart -->
        <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6" style="animation-delay: 0.5s">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Statistik Pendaftaran</h3>
                    <p class="text-sm text-gray-500">Peserta terdaftar per bulan</p>
                </div>
                <select class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>2025</option>
                    <option>2024</option>
                </select>
            </div>
            <div class="chart-container">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6" style="animation-delay: 0.6s">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Kategori Lomba</h3>
                    <p class="text-sm text-gray-500">Distribusi peserta per kategori</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Top Performers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6" style="animation-delay: 0.7s">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">User baru terdaftar</p>
                        <p class="text-xs text-gray-500">John Doe bergabung sebagai peserta</p>
                    </div>
                    <span class="text-xs text-gray-400">5 min ago</span>
                </div>
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-trophy text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Pemenang baru</p>
                        <p class="text-xs text-gray-500">Jane Smith memenangkan Lomba Matematika</p>
                    </div>
                    <span class="text-xs text-gray-400">12 min ago</span>
                </div>
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-plus text-purple-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Lomba baru dibuat</p>
                        <p class="text-xs text-gray-500">Kompetisi Fisika 2025 telah ditambahkan</p>
                    </div>
                    <span class="text-xs text-gray-400">1 hour ago</span>
                </div>
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-star text-yellow-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Rating baru</p>
                        <p class="text-xs text-gray-500">Platform mendapat rating 5 bintang</p>
                    </div>
                    <span class="text-xs text-gray-400">2 hours ago</span>
                </div>
            </div>
        </div>

        <!-- Top Performers -->
        <div class="fade-in-up bg-white rounded-2xl shadow-lg p-6" style="animation-delay: 0.8s">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Top Performers</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-full flex items-center justify-center text-white font-bold">
                        1
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Sarah+Chen&background=667eea&color=fff" alt="User" class="w-10 h-10 rounded-full ring-2 ring-yellow-400">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Sarah Chen</p>
                        <p class="text-xs text-gray-500">5 Championships Won</p>
                    </div>
                    <i class="fas fa-crown text-yellow-500 text-xl"></i>
                </div>
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-br from-gray-400 to-gray-500 rounded-full flex items-center justify-center text-white font-bold">
                        2
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Michael+Brown&background=764ba2&color=fff" alt="User" class="w-10 h-10 rounded-full">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Michael Brown</p>
                        <p class="text-xs text-gray-500">4 Championships Won</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-500 rounded-full flex items-center justify-center text-white font-bold">
                        3
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Emily+Davis&background=f093fb&color=fff" alt="User" class="w-10 h-10 rounded-full">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">Emily Davis</p>
                        <p class="text-xs text-gray-500">3 Championships Won</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
