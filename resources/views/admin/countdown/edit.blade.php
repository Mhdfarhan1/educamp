@extends('layouts.app')

@section('title', 'Edit Waktu Countdown')

@section('content')
<div class="p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-6 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-clock text-blue-500"></i>
            <span>Edit Waktu Countdown</span>
        </h2>

        {{-- Alert sukses/error --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded-lg">
                {{ session('success') }}
            </div>
        @elseif (session('error'))
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.countdown.update', $countdown->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Judul Event --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Judul Event</label>
                <input type="text" name="judul_event" required
                    value="{{ old('judul_event', $countdown->judul_event) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan judul event">
                @error('judul_event')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Tuliskan deskripsi event">{{ old('deskripsi', $countdown->deskripsi) }}</textarea>
            </div>

            {{-- Waktu Mulai & Selesai --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tanggal Mulai</label>
                    <input type="datetime-local" name="tanggal_mulai" required
                        value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($countdown->tanggal_mulai)->format('Y-m-d\TH:i')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tanggal Selesai</label>
                    <input type="datetime-local" name="tanggal_selesai" required
                        value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($countdown->tanggal_selesai)->format('Y-m-d\TH:i')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Status</label>
                <select name="status" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="aktif" {{ old('status', $countdown->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $countdown->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6">
                <a href="{{ route('admin.countdown.index') }}" 
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-300">
                    Batal
                </a>
                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all duration-300">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
