@extends('layouts.app')

@section('title', 'Tambah Data Lomba')

@section('content')
<div class="p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-6 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-plus text-blue-600"></i>
            <span>Tambah Data Lomba</span>
        </h2>

        {{-- [PENTING] Menampilkan semua error validasi di bagian atas --}}
        @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-300 text-sm text-red-700 rounded-lg p-4" role="alert">
            <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Form Tambah Lomba --}}
        <form action="{{ route('admin.lomba.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="nama_lomba" class="block text-gray-700 font-medium mb-1">Nama Lomba</label>
                <input type="text" id="nama_lomba" name="nama_lomba" value="{{ old('nama_lomba') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan nama lomba">
                @error('nama_lomba') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="kategori" class="block text-gray-700 font-medium mb-1">Kategori</label>
                <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Misal: Akademik, Seni, Olahraga">
                @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Tulis deskripsi lomba">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal pendaftaran --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tanggal_pendaftaran_mulai" class="block text-gray-700 font-medium mb-1">Pendaftaran Mulai</label>
                    <input type="date" id="tanggal_pendaftaran_mulai" name="tanggal_pendaftaran_mulai" value="{{ old('tanggal_pendaftaran_mulai') }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    @error('tanggal_pendaftaran_mulai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tanggal_pendaftaran_selesai" class="block text-gray-700 font-medium mb-1">Pendaftaran Selesai</label>
                    <input type="date" id="tanggal_pendaftaran_selesai" name="tanggal_pendaftaran_selesai" value="{{ old('tanggal_pendaftaran_selesai') }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    @error('tanggal_pendaftaran_selesai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Jadwal lomba --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tanggal_mulai" class="block text-gray-700 font-medium mb-1">Pelaksanaan Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    @error('tanggal_mulai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tanggal_selesai" class="block text-gray-700 font-medium mb-1">Pelaksanaan Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    @error('tanggal_selesai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Tempat --}}
            <div>
                <label for="tempat" class="block text-gray-700 font-medium mb-1">Tempat</label>
                <input type="text" id="tempat" name="tempat" value="{{ old('tempat') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan tempat pelaksanaan lomba">
                @error('tempat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-gray-700 font-medium mb-1">Status</label>
                <select id="status" name="status" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="dibuka" {{ old('status') == 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                    <option value="ditutup" {{ old('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 mt-6">
                <a href="{{ route('admin.lomba.index') }}"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-300">
                    Batal
                </a>
                <button id="btnSubmit" type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-300 font-semibold flex items-center justify-center gap-2">
                    <span id="btnText">Simpan</span>
                    <svg id="btnSpinner" class="hidden w-5 h-5 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('form').on('submit', function(e) {
        e.preventDefault(); // cegah submit langsung

        const btn = $(this).find('#btnSubmit');
        const btnText = btn.find('#btnText');
        const btnSpinner = btn.find('#btnSpinner');

        // Cegah tombol double click
        if($(this).data('submitted')) return;
        $(this).data('submitted', true);
        btn.prop('disabled', true);

        // Tampilkan spinner & ubah teks
        btnText.text('Memproses...'); // ganti teks tombol
        btnSpinner.removeClass('hidden');

        // Submit form setelah spinner muncul
        setTimeout(() => {
            this.submit();
        }, 100); // delay 100ms cukup agar spinner terlihat
    });
});
</script>
@endpush


