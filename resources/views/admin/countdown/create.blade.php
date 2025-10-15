@extends('layouts.app')

@section('title', 'Tambah Waktu Countdown')

@section('content')
<div class="p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-6 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-clock text-blue-600"></i>
            <span>Tambah Waktu Countdown</span>
        </h2>

        {{-- [VALIDASI ERROR] --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-300 text-sm text-red-700 rounded-lg p-4">
                <strong class="font-bold">Oops! Ada kesalahan:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM TAMBAH COUNTDOWN --}}
        <form action="{{ route('admin.countdown.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Judul Event --}}
            <div>
                <label for="judul_event" class="block text-gray-700 font-medium mb-1">Judul Event</label>
                <input type="text" id="judul_event" name="judul_event" value="{{ old('judul_event') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                @error('judul_event') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Waktu Mulai --}}
            <div>
                <label for="tanggal_mulai" class="block text-gray-700 font-medium mb-1">Tanggal Mulai Pendaftaran</label>
                <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                @error('tanggal_mulai') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Waktu Selesai --}}
            <div>
                <label for="tanggal_selesai" class="block text-gray-700 font-medium mb-1">Tanggal Selesai Pendaftaran</label>
                <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                @error('tanggal_selesai') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-gray-700 font-medium mb-1">Status</label>
                <select id="status" name="status" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="">-- Pilih Status --</option>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') 
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 mt-6">
                <a href="{{ route('admin.countdown.index') }}"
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
        e.preventDefault();

        const btn = $(this).find('#btnSubmit');
        const btnText = btn.find('#btnText');
        const btnSpinner = btn.find('#btnSpinner');

        if($(this).data('submitted')) return;
        $(this).data('submitted', true);
        btn.prop('disabled', true);

        btnText.text('Menyimpan...');
        btnSpinner.removeClass('hidden');

        setTimeout(() => { this.submit(); }, 100);
    });
});
</script>
@endpush
