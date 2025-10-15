@extends('layouts.app')

@section('title', 'Edit Data Lomba')

@section('content')
<div class="p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-6 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-pen text-yellow-500"></i>
            <span>Edit Data Lomba</span>
        </h2>

        {{-- Alert sukses atau error --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded-lg">
                {{ session('success') }}
            </div>
        @elseif (session('error'))
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form Edit Lomba --}}
        <form action="{{ route('admin.lomba.update', $lomba->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Lomba</label>
                <input type="text" name="nama_lomba" required
                    value="{{ old('nama_lomba', $lomba->nama_lomba) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan nama lomba">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Kategori</label>
                <input type="text" name="kategori" required
                    value="{{ old('kategori', $lomba->kategori) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Misal: Akademik, Seni, Olahraga">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Tulis deskripsi lomba">{{ old('deskripsi', $lomba->deskripsi) }}</textarea>
            </div>

            {{-- Tanggal pendaftaran --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tanggal Pendaftaran Mulai</label>
                    <input type="date" name="tanggal_pendaftaran_mulai" required
                        value="{{ old('tanggal_pendaftaran_mulai', $lomba->tanggal_pendaftaran_mulai->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tanggal Pendaftaran Selesai</label>
                    <input type="date" name="tanggal_pendaftaran_selesai" required
                        value="{{ old('tanggal_pendaftaran_selesai', $lomba->tanggal_pendaftaran_selesai->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
            </div>

            {{-- Jadwal lomba --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tanggal Mulai Lomba</label>
                    <input type="date" name="tanggal_mulai" required
                        value="{{ old('tanggal_mulai', $lomba->tanggal_mulai->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tanggal Selesai Lomba</label>
                    <input type="date" name="tanggal_selesai" required
                        value="{{ old('tanggal_selesai', $lomba->tanggal_selesai->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
            </div>

            {{-- Tempat --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Tempat</label>
                <input type="text" name="tempat" required
                    value="{{ old('tempat', $lomba->tempat) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan tempat pelaksanaan lomba">
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Status</label>
                <select name="status" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="dibuka" {{ old('status', $lomba->status) == 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                    <option value="ditutup" {{ old('status', $lomba->status) == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    <option value="selesai" {{ old('status', $lomba->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6">
                <a href="{{ route('admin.lomba.index') }}" 
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-300">
                    Batal
                </a>
                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all duration-300">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
