@extends('peserta.layout.app')

@section('title', 'Form Pendaftaran Lomba')

@section('content')
    <div class="bg-gradient-to-b from-blue-50 to-slate-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto bg-white shadow-2xl rounded-3xl p-8 border border-gray-200">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 flex items-center gap-3">
                <i class="fa-solid fa-trophy text-blue-600"></i>
                <span>Pendaftaran Lomba: {{ $lomba->nama_lomba }}</span>
            </h2>

            {{-- Pesan error validasi --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-300 text-sm text-red-700 rounded-xl p-4 animate-pulse"
                    role="alert">
                    <strong class="font-semibold">Terjadi kesalahan:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form pendaftaran --}}
            <form id="pendaftaranForm" action="{{ route('peserta.pendaftaran.store') }}" method="POST"
                enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="id_lomba" value="{{ $lomba->id }}">

                {{-- Asal Sekolah --}}
                <div class="relative">
                    <label for="asal_sekolah" class="block text-gray-700 font-medium mb-2">Asal Sekolah</label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required
                        class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none shadow-sm transition-all duration-200"
                        placeholder="Masukkan asal sekolah">
                </div>

                {{-- Kategori Peserta --}}
                <div class="relative">
                    <label for="kategori_peserta" class="block text-gray-700 font-medium mb-2">Kategori Peserta</label>
                    <select id="kategori_peserta" name="kategori_peserta" required
                        class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none shadow-sm transition-all duration-200">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="individu" {{ old('kategori_peserta') == 'individu' ? 'selected' : '' }}>Individu
                        </option>
                        <option value="tim" {{ old('kategori_peserta') == 'tim' ? 'selected' : '' }}>Tim</option>
                    </select>
                </div>

                {{-- Nama Tim --}}
                <div id="nama_tim_field" style="display: none;" class="relative">
                    <label for="nama_tim" class="block text-gray-700 font-medium mb-2">Nama Tim</label>
                    <input type="text" id="nama_tim" name="nama_tim" value="{{ old('nama_tim') }}"
                        class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none shadow-sm transition-all duration-200"
                        placeholder="Masukkan nama tim">
                </div>

                {{-- Bukti Pendaftaran --}}
                <div class="relative">
                    <label for="bukti_pendaftaran" class="block text-gray-700 font-medium mb-2">Bukti Pendaftaran
                        (PDF/JPG/PNG)</label>
                    <input type="file" id="bukti_pendaftaran" name="bukti_pendaftaran" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none shadow-sm transition-all duration-200 cursor-pointer">
                </div>

                {{-- Tombol Submit --}}
                <div class="flex items-center justify-end gap-4 mt-6">
                    <a href="{{ route('peserta.pendaftaran.index') }}"
                        class="px-5 py-3 bg-gray-300 text-gray-700 rounded-xl hover:bg-gray-400 transition font-medium">
                        Kembali
                    </a>
                    <button id="submitBtn" type="submit"
                        class="relative px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all duration-300 font-semibold flex items-center justify-center">
                        <span id="btnText">Daftar Sekarang</span>
                        <svg id="spinner" class="hidden animate-spin h-5 w-5 text-white ml-2"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle field Nama Tim
        const kategoriSelect = document.getElementById('kategori_peserta');
        const namaTimField = document.getElementById('nama_tim_field');

        kategoriSelect.addEventListener('change', function () {
            namaTimField.style.display = this.value === 'tim' ? 'block' : 'none';
        });

        if (kategoriSelect.value === 'tim') {
            namaTimField.style.display = 'block';
        }

        // Spinner & disable button saat submit
        const form = document.getElementById('pendaftaranForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const spinner = document.getElementById('spinner');

        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            btnText.textContent = 'Menyimpan...';
            spinner.classList.remove('hidden');
        });
    </script>
@endpush