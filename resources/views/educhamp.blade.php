<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu-Champ | Portal Lomba Sekolah Nasional #1 di Indonesia</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_educhamp.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_educhamp.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Tambahkan di <head> atau sebelum </body> -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Menggunakan font Poppins sebagai default */
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Style tambahan untuk header saat di-scroll */
        .header-scrolled {
            background-color: white;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">
    <header id="header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-6 flex justify-between items-center h-20">
            <a href="#" class="flex items-center space-x-2">
                <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="EduChamp Logo"
                    class="h-32 md:h-32 object-contain">
            </a>

            <nav class="hidden md:flex items-center space-x-8">
                <a href="#hero" class="text-gray-600 hover:text-blue-600 font-medium">Beranda</a>
                <a href="#lomba" class="text-gray-600 hover:text-blue-600 font-medium">Lomba</a>
                <a href="#fitur" class="text-gray-600 hover:text-blue-600 font-medium">Fitur</a>
                <a href="#testimoni" class="text-gray-600 hover:text-blue-600 font-medium">Testimoni</a>
            </nav>

            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('login') }}"
                    class="border border-blue-600 text-blue-600 font-semibold px-5 py-2 rounded-full hover:bg-blue-600 hover:text-white transition duration-300">
                    Login
                </a>
                <a href="{{ url('/register') }}"
                    class="bg-blue-600 text-white font-semibold px-5 py-2 rounded-full shadow-md hover:bg-blue-700 transition duration-300">
                    Daftar
                </a>
            </div>

            <button id="mobile-menu-btn" class="md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="21" y1="6" x2="3" y2="6"></line>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                    <line x1="21" y1="18" x2="7" y2="18"></line>
                </svg>
            </button>
        </div>

        <div id="mobile-menu"
            class="fixed top-0 left-0 h-full w-3/4 max-w-xs bg-white shadow-xl transform -translate-x-full transition-transform duration-300 z-50">
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <a href="#">
                    <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="EduChamp Logo"
                        class="h-32 object-contain">
                </a>
                <button id="mobile-menu-close" class="text-2xl text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="flex flex-col px-6 py-8 space-y-6">
                <a href="#hero" class="text-gray-600 hover:text-blue-600 font-medium text-lg">Beranda</a>
                <a href="#lomba" class="text-gray-600 hover:text-blue-600 font-medium text-lg">Lomba</a>
                <a href="#fitur" class="text-gray-600 hover:text-blue-600 font-medium text-lg">Fitur</a>
                <a href="#testimoni" class="text-gray-600 hover:text-blue-600 font-medium text-lg">Testimoni</a>

                <div class="flex flex-col space-y-4 pt-4 border-t">
                    <a href="{{ route('login') }}"
                        class="border border-blue-600 text-blue-600 text-center font-semibold px-5 py-3 rounded-full hover:bg-blue-600 hover:text-white transition duration-300">
                        Login
                    </a>
                    <a href="#daftar"
                        class="bg-blue-600 text-white text-center font-semibold px-5 py-3 rounded-full shadow-md hover:bg-blue-700 transition duration-300">
                        Daftar
                    </a>
                </div>
            </nav>
        </div>

        <div id="overlay" class="fixed inset-0 bg-black/50 hidden z-40"></div>
    </header>

    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/60 z-40 hidden"></div>

    <div id="mobile-menu"
        class="fixed top-0 left-0 h-screen w-72 bg-white z-50 shadow-xl transform -translate-x-full transition-transform duration-300 ease-in-out">
        <div class="flex justify-between items-center p-6 border-b">
            <span class="text-xl font-bold text-blue-600">EduChamp</span>
            <button id="close-menu-btn" class="text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="flex flex-col p-6 space-y-4">
            <a href="#hero" class="text-gray-700 hover:text-blue-600 text-lg">Beranda</a>
            <a href="#lomba" class="text-gray-700 hover:text-blue-600 text-lg">Lomba</a>
            <a href="#fitur" class="text-gray-700 hover:text-blue-600 text-lg">Fitur</a>
            <a href="#testimoni" class="text-gray-700 hover:text-blue-600 text-lg">Testimoni</a>

            <a href="#"
                class="w-full bg-blue-600 text-white text-center font-semibold mt-4 px-5 py-3 rounded-full shadow-md hover:bg-blue-700 transition duration-300">
                Daftar
            </a>
        </nav>
    </div>


    <main>
        <section id="hero" class="min-h-screen flex flex-col md:flex-row justify-center md:items-center bg-white">
            <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
                <!-- Teks -->
                <div class="text-center md:text-left flex flex-col justify-center mt-32 md:mt-0">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-snug mb-4 animate-fade-in-up">
                        <span class="text-blue-600">EduChamp</span> Platform Kompetisi Siswa Indonesia
                    </h1>
                    <p class="text-base md:text-lg text-gray-600 mb-8 animate-fade-in-up-delay-1">
                        EduChamp adalah sebuah platform atau portal web yang dirancang khusus sebagai pusat informasi
                        dan pendaftaran lomba-lomba sekolah untuk siswa dan siswi.
                    </p>

                    <div class="flex justify-center md:justify-start space-x-4 animate-fade-in-up-delay-2">
                        <a href="#lomba"
                            class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transform hover:scale-105 transition duration-300">
                            Lihat Daftar Lomba
                        </a>
                        <a href="#fitur"
                            class="bg-gray-200 text-gray-800 font-semibold px-6 py-3 rounded-full hover:bg-gray-300 transition duration-300">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>

                <!-- Gambar -->
                <div class="animate-fade-in-left mt-20 md:mt-0">
                    <img src="{{ asset('assets/images/gambar.png') }}" alt="Siswa berprestasi"
                        class="rounded-2xl shadow-2xl w-4/5 md:w-3/4 lg:w-2/3 mx-auto h-auto object-cover">
                </div>
            </div>
        </section>

        <!--waktu timeline-->
        <section id="waktu" class="py-20 bg-gray-50 w-full">
            <div class="w-full max-w-7xl mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6 animate-fade-in-up">
                    <span class="text-blue-600">Hitung Mundur</span>
                    <span class="text-gray-900">Lomba Terdekat</span>
                </h2>

                @if($data)
                    <p class="text-lg md:text-lg text-gray-600 mb-12 animate-fade-in-up-delay-1">
                        <strong>{{ $data->judul_event }}</strong> —
                        {{ $data->deskripsi ?? 'Segera daftarkan dirimu sebelum waktu habis!' }}
                    </p>

                    <div id="countdown" class="flex justify-center gap-6 md:gap-6 flex-wrap" data-endtime="{{ $endTime }}">
                        <!-- Hari -->
                        <div
                            class="bg-white shadow-md border border-blue-100 rounded-xl p-4 w-24 hover:scale-105 transform transition duration-300">
                            <span id="days" class="text-3xl md:text-4xl font-extrabold text-blue-600 block">00</span>
                            <p class="text-gray-600 mt-1 font-medium">Hari</p>
                        </div>

                        <!-- Jam -->
                        <div
                            class="bg-white shadow-md border border-blue-100 rounded-xl p-4 w-24 hover:scale-105 transform transition duration-300">
                            <span id="hours" class="text-3xl md:text-4xl font-extrabold text-blue-600 block">00</span>
                            <p class="text-gray-600 mt-1 font-medium">Jam</p>
                        </div>

                        <!-- Menit -->
                        <div
                            class="bg-white shadow-md border border-blue-100 rounded-xl p-4 w-24 hover:scale-105 transform transition duration-300">
                            <span id="minutes" class="text-3xl md:text-4xl font-extrabold text-blue-600 block">00</span>
                            <p class="text-gray-600 mt-1 font-medium">Menit</p>
                        </div>

                        <!-- Detik -->
                        <div
                            class="bg-white shadow-md border border-blue-100 rounded-xl p-4 w-24 hover:scale-105 transform transition duration-300">
                            <span id="seconds" class="text-3xl md:text-4xl font-extrabold text-blue-600 block">00</span>
                            <p class="text-gray-600 mt-1 font-medium">Detik</p>
                        </div>
                    </div>

                    <p class="text-gray-500 mt-6 text-sm">
                        Berakhir pada:
                        <strong>
                            {{ \Carbon\Carbon::parse($data->tanggal_selesai)->translatedFormat('l, d F Y') }} Jam:
                            {{ \Carbon\Carbon::parse($data->tanggal_selesai)->format('H:i') }}
                        </strong>
                    </p>

                @else
                    <p class="text-gray-500 text-lg mt-8">
                        Belum ada lomba aktif saat ini.
                    </p>
                @endif
            </div>
        </section>



        <!--daftar lomba-->
        <section id="lomba" class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 animate-fade-in-up">
                        <span class="text-blue-600">Lomba Populer</span> Bulan Ini
                    </h2>
                    <p class="text-lg text-gray-600 mt-2 animate-fade-in-up delay-100">Jangan sampai ketinggalan
                        kompetisi paling bergengsi.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Card Template -->
                    <div
                        class="relative bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 hover:shadow-2xl transition duration-500 reveal-card">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1579547945413-497e1b991e61?q=80&w=1470"
                                alt="Olimpiade Sains" class="w-full h-56 object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300">
                            </div>
                        </div>
                        <div class="p-6">
                            <span
                                class="inline-block text-sm font-semibold text-blue-600 bg-blue-100 px-4 py-1 rounded-full animate-pulse">Sains</span>
                            <h3 class="text-xl font-bold mt-4 mb-2 hover:text-blue-600 transition-colors">Olimpiade
                                Sains Nasional 2025</h3>
                            <p class="text-gray-600 mb-4 text-sm">Uji kemampuanmu dalam bidang Fisika, Kimia, dan
                                Biologi tingkat nasional.</p>
                            <div class="flex justify-between items-center text-sm text-gray-500 border-t pt-4">
                                <span><i class="fas fa-calendar-alt mr-2"></i>Tutup: 30 Okt 2025</span>
                                <a href="#"
                                    class="group relative inline-flex items-center justify-center px-5 py-2 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-600 to-cyan-500 shadow-lg hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 overflow-hidden">
                                    <span class="relative z-10 flex items-center gap-1">Lihat Detail <i
                                            class="fas fa-arrow-right transition-transform duration-300 group-hover:translate-x-1"></i></span>
                                    <span
                                        class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-20 rounded-xl transition duration-300"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="relative bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 hover:shadow-2xl transition duration-500 reveal-card"
                        style="animation-delay: 150ms;">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1532"
                                alt="Debat Bahasa Inggris" class="w-full h-56 object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300">
                            </div>
                        </div>
                        <div class="p-6">
                            <span
                                class="inline-block text-sm font-semibold text-green-600 bg-green-100 px-4 py-1 rounded-full animate-pulse">Bahasa</span>
                            <h3 class="text-xl font-bold mt-4 mb-2 hover:text-green-600 transition-colors">National
                                English Debate Competition</h3>
                            <p class="text-gray-600 mb-4 text-sm">Asah kemampuan berpikir kritis dan berbicara di depan
                                umum dalam bahasa Inggris.</p>
                            <div class="flex justify-between items-center text-sm text-gray-500 border-t pt-4">
                                <span><i class="fas fa-calendar-alt mr-2"></i>Tutup: 15 Nov 2025</span>
                                <a href="#"
                                    class="group relative inline-flex items-center justify-center px-5 py-2 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-600 to-cyan-500 shadow-lg hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 overflow-hidden">
                                    <span class="relative z-10 flex items-center gap-1">Lihat Detail <i
                                            class="fas fa-arrow-right transition-transform duration-300 group-hover:translate-x-1"></i></span>
                                    <span
                                        class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-20 rounded-xl transition duration-300"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="relative bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 hover:shadow-2xl transition duration-500 reveal-card"
                        style="animation-delay: 300ms;">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1596495577886-d9256f44238b?q=80&w=1470"
                                alt="Lomba Cerdas Cermat" class="w-full h-56 object-cover">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300">
                            </div>
                        </div>
                        <div class="p-6">
                            <span
                                class="inline-block text-sm font-semibold text-purple-600 bg-purple-100 px-4 py-1 rounded-full animate-pulse">Umum</span>
                            <h3 class="text-xl font-bold mt-4 mb-2 hover:text-purple-600 transition-colors">Lomba Cerdas
                                Cermat Kebangsaan</h3>
                            <p class="text-gray-600 mb-4 text-sm">Tunjukkan wawasan kebangsaan dan pengetahuan umum di
                                LCC tingkat nasional.</p>
                            <div class="flex justify-between items-center text-sm text-gray-500 border-t pt-4">
                                <span><i class="fas fa-calendar-alt mr-2"></i>Tutup: 25 Nov 2025</span>
                                <a href="#"
                                    class="group relative inline-flex items-center justify-center px-5 py-2 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-600 to-cyan-500 shadow-lg hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 overflow-hidden">
                                    <span class="relative z-10 flex items-center gap-1">Lihat Detail <i
                                            class="fas fa-arrow-right transition-transform duration-300 group-hover:translate-x-1"></i></span>
                                    <span
                                        class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-20 rounded-xl transition duration-300"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="fitur" class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 animate-fade-in-up">
                        Mengapa Memilih <span class="text-blue-600">EduChamp?</span>
                    </h2>
                    <p class="text-lg text-gray-600 mt-2 animate-fade-in-up delay-100">
                        Kami menyediakan platform terbaik untuk pertumbuhan prestasimu.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Feature Card -->
                    <div
                        class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-500 reveal-feature">
                        <div
                            class="bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 w-20 h-20 rounded-full mx-auto flex items-center justify-center text-3xl mb-4 animate-bounce hover:animate-pulse">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2 hover:text-blue-600 transition-colors">Lomba Terverifikasi
                        </h3>
                        <p class="text-gray-600">Semua kompetisi diselenggarakan oleh institusi terpercaya dan
                            terverifikasi.</p>
                    </div>

                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-500 reveal-feature"
                        style="animation-delay: 100ms;">
                        <div
                            class="bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 w-20 h-20 rounded-full mx-auto flex items-center justify-center text-3xl mb-4 animate-bounce hover:animate-pulse">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2 hover:text-blue-600 transition-colors">Sertifikat Nasional
                        </h3>
                        <p class="text-gray-600">Dapatkan sertifikat resmi yang diakui secara nasional untuk setiap
                            prestasi.</p>
                    </div>

                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-500 reveal-feature"
                        style="animation-delay: 200ms;">
                        <div
                            class="bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 w-20 h-20 rounded-full mx-auto flex items-center justify-center text-3xl mb-4 animate-bounce hover:animate-pulse">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2 hover:text-blue-600 transition-colors">Hadiah Menarik</h3>
                        <p class="text-gray-600">Menangkan hadiah uang tunai, beasiswa, dan berbagai hadiah menarik
                            lainnya.</p>
                    </div>

                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-500 reveal-feature"
                        style="animation-delay: 300ms;">
                        <div
                            class="bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 w-20 h-20 rounded-full mx-auto flex items-center justify-center text-3xl mb-4 animate-bounce hover:animate-pulse">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2 hover:text-blue-600 transition-colors">Jaringan & Pengalaman
                        </h3>
                        <p class="text-gray-600">Bangun jaringan dengan siswa berprestasi dari seluruh penjuru
                            Indonesia.</p>
                    </div>
                </div>
            </div>
        </section>

        <!DOCTYPE html>
        <html lang="id">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Timeline Pendaftaran EduChamp</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
        </head>

        <body class="bg-gray-50">

            <section id="timeline" class="py-12 md:py-20">
                <div class="container mx-auto px-4 md:px-6">
                    <div class="text-center mb-12 md:mb-20">
                        <h2 class="text-2xl md:text-4xl font-bold text-gray-800">Timeline Pendaftaran</h2>
                        <p class="text-gray-600 mt-2 text-sm md:text-base">Jadwal kegiatan kompetisi EduChamp</p>
                    </div>

                    <div class="relative max-w-5xl mx-auto">
                        <!-- Garis tengah desktop -->
                        <div
                            class="absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-blue-300 hidden md:block">
                        </div>

                        <!-- Garis tengah mobile -->
                        <div class="absolute left-5 top-0 h-full w-0.5 bg-blue-300 md:hidden"></div>

                        <div class="space-y-8 md:space-y-16">

                            <!-- Item 1 - Kiri (Desktop) -->
                            <div class="relative flex items-start md:items-center">
                                <!-- Mobile: Icon di kiri -->
                                <div
                                    class="md:hidden absolute left-0 w-10 h-10 flex items-center justify-center bg-blue-500 rounded-full z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <!-- Content -->
                                <div class="w-full md:w-1/2 md:pr-8 pl-14 md:pl-0">
                                    <div
                                        class="bg-white p-4 md:p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                                        <div class="flex items-center gap-3 md:gap-4">
                                            <lottie-player
                                                src="https://assets6.lottiefiles.com/packages/lf20_jcikwtux.json"
                                                background="transparent" speed="1"
                                                class="w-16 h-16 md:w-24 md:h-24 flex-shrink-0" loop autoplay>
                                            </lottie-player>
                                            <div class="flex-1 md:text-right">
                                                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Pendaftaran
                                                </h3>
                                                <p class="text-xs md:text-sm text-gray-500">28 Juli - 15 Agustus 2025
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desktop: Icon di tengah -->
                                <div
                                    class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 w-12 h-12 items-center justify-center bg-blue-500 rounded-full z-10 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <div class="hidden md:block w-1/2"></div>
                            </div>

                            <!-- Item 2 - Kanan (Desktop) -->
                            <div class="relative flex items-start md:items-center">
                                <!-- Mobile: Icon di kiri -->
                                <div
                                    class="md:hidden absolute left-0 w-10 h-10 flex items-center justify-center bg-blue-500 rounded-full z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>

                                <div class="hidden md:block w-1/2"></div>

                                <!-- Content -->
                                <div class="w-full md:w-1/2 md:pl-8 pl-14 md:pl">
                                    <div
                                        class="bg-white p-4 md:p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                                        <div class="flex items-center gap-3 md:gap-4">
                                            <lottie-player
                                                src="https://assets6.lottiefiles.com/packages/lf20_ydo1amjm.json"
                                                background="transparent" speed="1"
                                                class="w-16 h-16 md:w-24 md:h-24 flex-shrink-0" loop autoplay>
                                            </lottie-player>
                                            <div class="flex-1">
                                                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Technical
                                                    Meeting</h3>
                                                <p class="text-xs md:text-sm text-gray-500">13 Agustus 2025</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desktop: Icon di tengah -->
                                <div
                                    class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 w-12 h-12 items-center justify-center bg-blue-500 rounded-full z-10 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Item 3 - Kiri (Desktop) -->
                            <div class="relative flex items-start md:items-center">
                                <!-- Mobile: Icon di kiri -->
                                <div
                                    class="md:hidden absolute left-0 w-10 h-10 flex items-center justify-center bg-blue-500 rounded-full z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <!-- Content -->
                                <div class="w-full md:w-1/2 md:pr-8 pl-14 md:pl-0">
                                    <div
                                        class="bg-white p-4 md:p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                                        <div class="flex items-center gap-3 md:gap-4">
                                            <lottie-player
                                                src="https://assets6.lottiefiles.com/packages/lf20_tutvdkg0.json"
                                                background="transparent" speed="1"
                                                class="w-16 h-16 md:w-24 md:h-24 flex-shrink-0" loop autoplay>
                                            </lottie-player>
                                            <div class="flex-1 md:text-right">
                                                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Pelaksanaan
                                                    Lomba</h3>
                                                <p class="text-xs md:text-sm text-gray-500">20 Agustus 2025</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desktop: Icon di tengah -->
                                <div
                                    class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 w-12 h-12 items-center justify-center bg-blue-500 rounded-full z-10 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <div class="hidden md:block w-1/2"></div>
                            </div>

                            <!-- Item 4 - Kanan (Desktop) -->
                            <div class="relative flex items-start md:items-center">
                                <!-- Mobile: Icon di kiri -->
                                <div
                                    class="md:hidden absolute left-0 w-10 h-10 flex items-center justify-center bg-blue-500 rounded-full z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <div class="hidden md:block w-1/2"></div>

                                <!-- Content -->
                                <div class="w-full md:w-1/2 md:pl-8 pl-14 md:pl">
                                    <div
                                        class="bg-white p-4 md:p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                                        <div class="flex items-center gap-3 md:gap-4">
                                            <lottie-player
                                                src="https://assets6.lottiefiles.com/packages/lf20_jcikwtux.json"
                                                background="transparent" speed="1"
                                                class="w-16 h-16 md:w-24 md:h-24 flex-shrink-0" loop autoplay>
                                            </lottie-player>
                                            <div class="flex-1">
                                                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Pengumuman &
                                                    Hadiah</h3>
                                                <p class="text-xs md:text-sm text-gray-500">25 Agustus 2025</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desktop: Icon di tengah -->
                                <div
                                    class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 w-12 h-12 items-center justify-center bg-blue-500 rounded-full z-10 shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <section id="cta" class="py-24 bg-gradient-to-r from-blue-600 to-blue-500 relative overflow-hidden">
                <!-- Ilustrasi background animasi -->
                <div class="absolute inset-0 opacity-10">
                    <img src="{{ asset('assets/images/hero-bg-shape.png') }}" alt="background shape"
                        class="w-full h-full object-cover">
                </div>

                <div class="container mx-auto px-6 text-center relative z-10 reveal-cta">
                    <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-4 animate-fade-in-up">
                        Siap <span class="text-yellow-400">Menjadi Juara</span> Berikutnya?
                    </h2>
                    <p class="text-lg md:text-xl text-blue-100 mb-8 animate-fade-in-up delay-150">
                        Ribuan siswa telah memulai perjalanan prestasi mereka. Jangan tunda lagi.
                    </p>

                    <!-- Tombol CTA -->
                    <div class="flex flex-col md:flex-row justify-center gap-4 animate-fade-in-up delay-300">
                        <a href="#daftar"
                            class="inline-block bg-white text-blue-600 font-bold px-8 py-4 rounded-full shadow-2xl text-lg hover:bg-gray-100 transform hover:scale-110 transition duration-500">
                            Daftar Sekarang Gratis!
                        </a>

                        <a href="#panduan"
                            class="inline-block border-2 border-white text-white font-semibold px-8 py-4 rounded-full hover:bg-white hover:text-blue-600 transform hover:scale-105 transition duration-300">
                            Lihat Panduan
                        </a>
                    </div>
                </div>

                <!-- Animasi dekoratif tambahan -->
                <div class="absolute bottom-0 right-0 w-32 h-32 bg-yellow-400 rounded-full opacity-30 animate-pulse">
                </div>
                <div class="absolute top-10 left-0 w-20 h-20 bg-white rounded-full opacity-20 animate-pulse delay-200">
                </div>
            </section>

    </main>

    <footer class="relative bg-gradient-to-br from-gray-900 via-slate-900 to-gray-900 text-white overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <!-- Floating circles -->
            <div class="absolute top-10 left-10 w-32 h-32 bg-blue-600/20 rounded-full blur-3xl float-slow"></div>
            <div class="absolute top-1/3 right-20 w-40 h-40 bg-purple-600/20 rounded-full blur-3xl float-medium"></div>
            <div class="absolute bottom-20 left-1/4 w-48 h-48 bg-pink-600/20 rounded-full blur-3xl float-fast"></div>
            <div class="absolute bottom-10 right-10 w-36 h-36 bg-yellow-600/20 rounded-full blur-3xl pulse-bg"></div>

            <!-- Grid pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="grid grid-cols-12 h-full">
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                    <div class="border-r border-white/10"></div>
                </div>
            </div>

            <!-- Decorative shapes -->
            <div class="absolute top-20 right-40 w-20 h-20 border-2 border-blue-500/20 rotate-45 rotate-slow"></div>
            <div class="absolute bottom-40 left-60 w-16 h-16 border-2 border-purple-500/20 rounded-full rotate-slow">
            </div>
        </div>

        <div class="container mx-auto px-4 md:px-6 py-12 md:py-16 relative z-10">
            <!-- Newsletter Section -->
            <div class="mb-12 md:mb-16 text-center max-w-2xl mx-auto">
                <div
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600/20 to-purple-600/20 px-4 py-2 rounded-full mb-4 backdrop-blur-sm border border-blue-500/20">
                    <i class="fas fa-bell text-yellow-400"></i>
                    <span class="text-sm font-semibold">Stay Updated</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold mb-3 gradient-text">
                    Dapatkan Update Lomba Terbaru
                </h3>
                <p class="text-gray-400 mb-6 text-sm md:text-base">
                    Berlangganan newsletter kami dan jangan lewatkan kesempatan emas!
                </p>
                <div class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input type="email" placeholder="Masukkan email Anda..."
                        class="flex-1 px-4 md:px-6 py-3 md:py-4 rounded-full bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:bg-white/10 transition-all">
                    <button
                        class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 md:px-8 py-3 md:py-4 rounded-full font-semibold hover:shadow-lg hover:shadow-blue-500/50 transform hover:scale-105 transition-all duration-300 whitespace-nowrap">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Subscribe
                    </button>
                </div>
            </div>

            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <!-- EduChamp Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 mb-4">
                        <!-- Box putih di belakang logo -->
                        <div
                            class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-[0_0_15px_3px_rgba(255,255,255,0.5)]">
                            <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="EduChamp Logo"
                                class="w-10 h-10 object-contain">
                        </div>

                        <h3 class="text-2xl font-bold gradient-text">EduChamp</h3>
                    </div>

                    <p class="text-gray-400 leading-relaxed text-sm">
                        Platform terdepan untuk menghubungkan siswa Indonesia dengan berbagai kompetisi bergengsi dan
                        membangun masa depan yang cemerlang.
                    </p>
                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <i class="fas fa-award text-yellow-500"></i>
                        <span>Dipercaya 5000+ Siswa</span>
                    </div>
                </div>

                <!-- Tautan Cepat -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-link text-blue-500"></i>
                        Tautan Cepat
                    </h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="#lomba"
                                class="link-hover text-gray-400 hover:text-blue-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-blue-500"></i>
                                Daftar Lomba
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-blue-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-blue-500"></i>
                                Tentang Kami
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-blue-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-blue-500"></i>
                                Blog & Artikel
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-blue-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-blue-500"></i>
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Bantuan & Legal -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-headset text-purple-500"></i>
                        Bantuan & Legal
                    </h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-purple-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-purple-500"></i>
                                FAQ
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-purple-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-purple-500"></i>
                                Pusat Bantuan
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-purple-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-purple-500"></i>
                                Syarat & Ketentuan
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="link-hover text-gray-400 hover:text-purple-400 transition-colors duration-300 text-sm flex items-center gap-2">
                                <i class="fas fa-chevron-right text-xs text-purple-500"></i>
                                Kebijakan Privasi
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact & Social -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-share-nodes text-pink-500"></i>
                        Hubungi Kami
                    </h3>

                    <!-- Contact Info -->
                    <div class="space-y-3 mb-6">
                        <a href="mailto:info@educhamp.id"
                            class="flex items-center gap-3 text-gray-400 hover:text-blue-400 transition-colors text-sm group">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-600/20 flex items-center justify-center group-hover:bg-blue-600/30 transition-colors">
                                <i class="fas fa-envelope text-blue-400"></i>
                            </div>
                            <span>info@educhamp.id</span>
                        </a>
                        <a href="tel:+6281234567890"
                            class="flex items-center gap-3 text-gray-400 hover:text-green-400 transition-colors text-sm group">
                            <div
                                class="w-8 h-8 rounded-lg bg-green-600/20 flex items-center justify-center group-hover:bg-green-600/30 transition-colors">
                                <i class="fas fa-phone text-green-400"></i>
                            </div>
                            <span>+62 812-3456-7890</span>
                        </a>
                    </div>

                    <!-- Social Media -->
                    <div class="space-y-2">
                        <p class="text-sm text-gray-500 font-semibold">Ikuti Kami:</p>
                        <div class="flex gap-3">
                            <a href="#"
                                class="social-icon w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600/20 to-blue-600/10 flex items-center justify-center text-blue-400 hover:from-blue-600 hover:to-blue-700 hover:text-white transform hover:scale-110 transition-all duration-300 border border-blue-600/20 hover:border-blue-500">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#"
                                class="social-icon w-10 h-10 rounded-xl bg-gradient-to-br from-pink-600/20 to-pink-600/10 flex items-center justify-center text-pink-400 hover:from-pink-600 hover:to-pink-700 hover:text-white transform hover:scale-110 transition-all duration-300 border border-pink-600/20 hover:border-pink-500">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#"
                                class="social-icon w-10 h-10 rounded-xl bg-gradient-to-br from-blue-700/20 to-blue-700/10 flex items-center justify-center text-blue-500 hover:from-blue-700 hover:to-blue-800 hover:text-white transform hover:scale-110 transition-all duration-300 border border-blue-700/20 hover:border-blue-600">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#"
                                class="social-icon w-10 h-10 rounded-xl bg-gradient-to-br from-red-600/20 to-red-600/10 flex items-center justify-center text-red-400 hover:from-red-600 hover:to-red-700 hover:text-white transform hover:scale-110 transition-all duration-300 border border-red-600/20 hover:border-red-500">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Banner -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
                <div class="footer-card rounded-2xl p-4 text-center">
                    <div class="text-2xl md:text-3xl font-bold text-blue-400 mb-1">5K+</div>
                    <div class="text-xs text-gray-500">Peserta Aktif</div>
                </div>
                <div class="footer-card rounded-2xl p-4 text-center">
                    <div class="text-2xl md:text-3xl font-bold text-purple-400 mb-1">100+</div>
                    <div class="text-xs text-gray-500">Kompetisi</div>
                </div>
                <div class="footer-card rounded-2xl p-4 text-center">
                    <div class="text-2xl md:text-3xl font-bold text-pink-400 mb-1">50Jt+</div>
                    <div class="text-xs text-gray-500">Total Hadiah</div>
                </div>
                <div class="footer-card rounded-2xl p-4 text-center">
                    <div class="text-2xl md:text-3xl font-bold text-yellow-400 mb-1">4.9★</div>
                    <div class="text-xs text-gray-500">Rating</div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="border-t border-white/10 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-gray-400 text-sm text-center md:text-left">
                        &copy; 2025 <span class="gradient-text font-semibold">EduChamp</span>. Semua Hak Cipta
                        Dilindungi.
                    </p>
                    <div class="flex items-center gap-6 text-sm text-gray-400">
                        <div class="flex items-center gap-2">
                            <span>Developed With</span>
                            <i class="fas fa-heart text-red-500 animate-pulse"></i>
                            <span>Muhamad farhan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll to top button -->
        <button id="scrollTop"
            class="fixed bottom-8 right-8 w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-full shadow-lg flex items-center justify-center text-white opacity-0 invisible hover:shadow-xl hover:scale-110 transition-all duration-300 z-50"
            aria-label="Scroll to top">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>


    <script>
        // --- SCRIPT UNTUK NAVBAR ---
        const header = document.getElementById('header');
        window.onscroll = function () {
            if (window.pageYOffset > 50) {
                header.classList.add('header-scrolled');
            } else {
                header.classList.remove('header-scrolled');
            }
        };

        const mobileMenu = document.getElementById('mobile-menu');
        const overlay = document.getElementById('overlay');
        const openBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('mobile-menu-close');
        const navLinks = document.querySelectorAll('#mobile-menu a');

        function openMenu() {
            mobileMenu.classList.remove('-translate-x-full');
            mobileMenu.classList.add('translate-x-0');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeMenu() {
            mobileMenu.classList.remove('translate-x-0');
            mobileMenu.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        openBtn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);
        overlay.addEventListener('click', closeMenu);
        navLinks.forEach(link => link.addEventListener('click', closeMenu));

        // --- SCRIPT UNTUK SCROLLREVEAL ---
        ScrollReveal().reveal('.animate-fade-in-up', {
            duration: 1000,
            distance: '30px',
            origin: 'bottom',
            easing: 'ease-out',
            opacity: 0
        });
        ScrollReveal().reveal('.animate-fade-in-up-delay-1', {
            duration: 1000,
            distance: '30px',
            origin: 'bottom',
            easing: 'ease-out',
            opacity: 0,
            delay: 200
        });
        ScrollReveal().reveal('.animate-fade-in-up-delay-2', {
            duration: 1000,
            distance: '30px',
            origin: 'bottom',
            easing: 'ease-out',
            opacity: 0,
            delay: 400
        });
        ScrollReveal().reveal('.animate-fade-in-left', {
            duration: 1000,
            distance: '50px',
            origin: 'left',
            easing: 'ease-out',
            opacity: 0
        });
        ScrollReveal().reveal('.reveal-card', {
            duration: 800,
            distance: '50px',
            origin: 'bottom',
            easing: 'ease-in-out',
            interval: 200
        });
        ScrollReveal().reveal('.reveal-feature', {
            duration: 800,
            distance: '40px',
            origin: 'bottom',
            easing: 'ease-in-out',
            interval: 150
        });
        ScrollReveal().reveal('.reveal-testimoni', {
            duration: 1000,
            scale: 0.9,
            easing: 'ease-out',
            interval: 200
        });
        ScrollReveal().reveal('.reveal-cta', {
            duration: 1200,
            scale: 0.85,
            easing: 'ease-out'
        });

        // waktu countdown #
        document.addEventListener("DOMContentLoaded", function () {
            const countdownEl = document.getElementById("countdown");

            if (!countdownEl) return;

            const endTimeAttr = countdownEl.dataset.endtime;
            if (!endTimeAttr) return;

            const endTime = new Date(endTimeAttr).getTime();

            const interval = setInterval(function () {
                const now = new Date().getTime();
                const distance = endTime - now;

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("days").innerHTML = days;
                document.getElementById("hours").innerHTML = hours;
                document.getElementById("minutes").innerHTML = minutes;
                document.getElementById("seconds").innerHTML = seconds;

                if (distance < 0) {
                    clearInterval(interval);
                    countdownEl.innerHTML = "<p class='text-red-500 font-bold'>Waktu Habis!</p>";
                }
            }, 1000);
        });
    </script>



</body>

</html>