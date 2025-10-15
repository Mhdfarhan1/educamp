<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar EduChamp</title>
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
        <img src="{{ asset('assets/images/logo_educhamp.png') }}" alt="EduChamp Logo" class="w-24 h-24 object-contain shadow-lg rounded-xl">
    </div>

    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Daftar Akun EduChamp</h2>
    <p class="text-center text-gray-500 mb-6">Buat akun baru untuk mulai mendaftar lomba</p>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="registerForm" method="POST" action="{{ url('/register') }}" class="space-y-4">
        @csrf
        <div>
            <input type="text" name="nama" placeholder="Nama Lengkap" class="w-full p-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
        </div>
        <div>
            <input type="email" name="email" placeholder="Email" class="w-full p-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
        </div>
        <div>
            <input type="password" name="password" placeholder="Password" class="w-full p-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
        </div>
        <div>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full p-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
        </div>

        <!-- Tombol daftar dengan spinner -->
        <button id="submitBtn" type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold text-lg shadow-lg hover:scale-105 transform transition duration-300 flex items-center justify-center gap-2">
            <span id="btnText">Daftar</span>
            <svg id="btnSpinner" class="w-5 h-5 text-white animate-spin hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        </button>
    </form>

    <div class="text-center mt-6">
        <p class="text-gray-500">Sudah punya akun?
            <a href="{{ url('/login') }}" class="text-blue-600 font-semibold hover:underline">Masuk Sekarang</a>
        </p>
    </div>
</div>

<!-- SweetAlert2 + jQuery -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#registerForm').submit(function(e) {
        e.preventDefault();
        let form = $(this);

        // Tampilkan spinner di tombol
        $('#btnText').hide();
        $('#btnSpinner').removeClass('hidden');

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: form.serialize(),
            success: function(response) {
                // Kembalikan tombol normal
                $('#btnText').show();
                $('#btnSpinner').addClass('hidden');

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Akun berhasil dibuat, silakan cek email Anda.',
                    confirmButtonColor: '#6366F1'
                }).then(() => {
                    form.trigger('reset'); // reset form
                });
            },
            error: function(xhr) {
                $('#btnText').show();
                $('#btnSpinner').addClass('hidden');

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: xhr.responseJSON?.message || 'Terjadi kesalahan',
                    confirmButtonColor: '#EF4444'
                });
            }
        });
    });
});
</script>

</body>
</html>
