<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduChamp - Portal Lomba Sekolah Nasional</title>
     <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_educhamp.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_educhamp.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        /* Animasi Logo Jatuh (Drop In) */
        @keyframes dropIn {
            0% {
                opacity: 0;
                transform: translateY(-100px) scale(0.8);
            }

            60% {
                opacity: 1;
                transform: translateY(10px) scale(1.05);
            }

            100% {
                transform: translateY(0) scale(1);
            }
        }

        /* Animasi Teks Muncul Per-Huruf (Slide Up) */
        @keyframes slideUpIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animasi Tombol Muncul (Pop Up) */
        @keyframes popUp {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Helper Classes untuk Animasi */
        .animate-dropIn {
            /* Menerapkan animasi dropIn pada logo */
            animation: dropIn 1s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        .animate-popUp {
            /* Menerapkan animasi popUp pada tombol */
            animation: popUp 0.8s ease-out forwards;
            animation-delay: 2s;
            /* Muncul setelah teks selesai */
            opacity: 0;
            /* Mulai dari tidak terlihat */
        }

        /* Digunakan oleh JavaScript untuk menganimasikan teks */
        .text-container {
            overflow: hidden;
            /* Menyembunyikan huruf sebelum muncul */
        }

        .stagger-reveal span {
            display: inline-block;
            opacity: 0;
            animation: slideUpIn 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
    </style>
</head>

<body class="bg-white text-gray-800 font-sans min-h-screen flex flex-col items-center justify-center text-center overflow-hidden">

    <div class="flex flex-col items-center">

        <div class="mb-6 animate-dropIn">
            <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="Logo EduChamp"
                class="w-48 h-40 mx-auto mb-4 object-contain transform hover:scale-110 transition duration-500 rounded-2xl shadow-lg ring-4 ring-blue-100">
        </div>

        <div class="text-container">
            <h1 class="text-3xl md:text-4xl font-extrabold text-blue-600 mb-2 stagger-reveal">
                Selamat Datang di EduChamp
            </h1>
        </div>

        <div class="text-container">
            <p class="text-gray-600 text-lg mb-6 stagger-reveal font-semibold" data-delay="1">
                Portal Lomba Sekolah Nasional
            </p>
        </div>


        <a href="{{ url('/educhamp') }}"
            class="animate-popUp bg-blue-600 text-white font-semibold px-8 py-3 rounded-full shadow-md hover:bg-blue-700 hover:shadow-xl transform hover:scale-105 transition duration-300 ease-in-out">
            Masuk ke Halaman Utama
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const elements = document.querySelectorAll('.stagger-reveal');

            elements.forEach((element, elementIndex) => {
                const text = element.innerText;
                element.innerHTML = ''; // Kosongkan elemen

                // Hitung delay awal berdasarkan elemen sebelumnya
                // Judul (index 0) mulai setelah 0.5s. Subjudul (index 1) mulai setelah judul selesai.
                let initialDelay = 0.5 + (elementIndex * text.length * 0.05);

                text.split('').forEach((char, charIndex) => {
                    const span = document.createElement('span');
                    // Gunakan &nbsp; untuk spasi agar tidak diabaikan
                    span.innerHTML = char === ' ' ? '&nbsp;' : char;

                    // Delay per huruf, ditambahkan ke delay awal
                    span.style.animationDelay = `${initialDelay + (charIndex * 0.05)}s`;

                    element.appendChild(span);
                });
            });
        });
    </script>

</body>

</html>