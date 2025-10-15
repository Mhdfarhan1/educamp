@extends('panitia.layout.app')

@section('title', 'Edit Sertifikat')

@section('content')
    <div class="p-6">
        <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-6 border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-pen text-yellow-500"></i>
                <span>Edit Sertifikat</span>
            </h2>

            {{-- Menampilkan error validasi --}}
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

            {{-- Form edit sertifikat --}}
            <form action="{{ route('panitia.sertifikat.update', $sertifikat->id) }}" method="POST"
                enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Pilih Peserta --}}
                <div>
                    <label for="id_peserta" class="block text-gray-700 font-medium mb-1">Peserta</label>
                    <select id="id_peserta" name="id_peserta" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <option value="">Pilih Peserta</option>
                        @foreach($pesertas as $peserta)
                            <option value="{{ $peserta->id }}" {{ $sertifikat->id_peserta == $peserta->id ? 'selected' : '' }}>
                                {{ $peserta->user->nama }}
                                @if($peserta->nama_tim) (Tim: {{ $peserta->nama_tim }}) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('id_peserta') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Pilih Lomba --}}
                <div>
                    <label for="id_lomba" class="block text-gray-700 font-medium mb-1">Lomba</label>
                    <select id="id_lomba" name="id_lomba" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <option value="">Pilih Lomba</option>
                        @foreach($lombas as $lomba)
                            <option value="{{ $lomba->id }}" {{ $sertifikat->id_lomba == $lomba->id ? 'selected' : '' }}>
                                {{ $lomba->nama_lomba }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_lomba') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- File Sertifikat --}}
                <div>
                    <label for="nama_file" class="block text-gray-700 font-medium mb-1">File Sertifikat</label>
                    @if($sertifikat->nama_file)
                        <p class="mb-2 text-sm text-gray-600">
                            File saat ini:
                            <a href="{{ asset('storage/sertifikats/' . $sertifikat->nama_file) }}" target="_blank"
                                class="text-blue-600 underline">
                                {{ $sertifikat->nama_file }}
                            </a>
                        </p>
                    @endif
                    <input type="file" id="nama_file" name="nama_file"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <small class="text-gray-500 text-sm">Kosongkan jika tidak ingin mengganti file. Bisa upload file apa
                        saja.</small>
                    @error('nama_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>


                {{-- Tanggal Cetak --}}
                <div>
                    <label for="tanggal_cetak" class="block text-gray-700 font-medium mb-1">Tanggal Cetak</label>
                    <input type="datetime-local" id="tanggal_cetak" name="tanggal_cetak"
                        value="{{ old('tanggal_cetak', \Carbon\Carbon::parse($sertifikat->tanggal_cetak)->format('Y-m-d\TH:i')) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                {{-- Tombol Submit --}}
                <div class="flex items-center justify-end gap-3 mt-6">
                    <a href="{{ route('panitia.sertifikat.index') }}"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-300">
                        Batal
                    </a>
                    <button id="btnSubmit" type="submit"
                        class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-all duration-300 font-semibold flex items-center justify-center gap-2">
                        <span id="btnText">Simpan Perubahan</span>
                        <svg id="btnSpinner" class="hidden w-5 h-5 animate-spin text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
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
        $(document).ready(function () {
            $('form').on('submit', function (e) {
                e.preventDefault();

                const btn = $(this).find('#btnSubmit');
                const btnText = btn.find('#btnText');
                const btnSpinner = btn.find('#btnSpinner');

                if ($(this).data('submitted')) return;
                $(this).data('submitted', true);
                btn.prop('disabled', true);

                btnText.text('Memproses...');
                btnSpinner.removeClass('hidden');

                setTimeout(() => this.submit(), 100);
            });
        });
    </script>
@endpush