<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login EduChamp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_educhamp.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_educhamp.png') }}">
</head>

<body class="bg-gradient-to-r from-blue-500 to-purple-600 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 relative overflow-hidden">
        <!-- Decorative gradient circle -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-purple-300 rounded-full opacity-50 animate-pulse"></div>
        <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-blue-300 rounded-full opacity-50 animate-pulse"></div>

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="EduChamp Logo"
                class="w-24 h-24 object-contain shadow-lg rounded-xl">
        </div>

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Selamat Datang!</h2>
        <p class="text-center text-gray-500 mb-6">Masuk untuk melanjutkan ke dashboard EduChamp</p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf
            <div>
                <input type="email" name="email" placeholder="Email"
                    class="w-full p-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
            </div>
            <div>
                <input type="password" name="password" placeholder="Password"
                    class="w-full p-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
            </div>

            <button type="submit"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold text-lg shadow-lg hover:scale-105 transform transition duration-300">
                Masuk
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="#" class="text-blue-600 hover:underline font-medium">Lupa Password?</a>
        </div>

        <div class="text-center mt-4">
            <p class="text-gray-500">Belum punya akun?
                <a href="#" class="text-blue-600 font-semibold hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#6366F1',
                timer: 3000
            });
        </script>
    @endif


</body>

</html>