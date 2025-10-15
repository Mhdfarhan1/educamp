@extends('panitia.layout.app')

@section('title', 'Edit Penilaian')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-bold text-blue-800 mb-6">Edit Penilaian</h2>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('panitia.penilaian.update', $penilaian->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold mb-1">Lomba</label>
                    <select name="id_lomba" class="w-full border p-2 rounded" required>
                        <option value="">Pilih Lomba</option>
                        @foreach($lombas as $lomba)
                            <option value="{{ $lomba->id }}" {{ $penilaian->id_lomba == $lomba->id ? 'selected' : '' }}>
                                {{ $lomba->nama_lomba }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Peserta</label>
                    <select name="id_peserta" class="w-full border p-2 rounded" required>
                        <option value="">Pilih Peserta</option>
                        @foreach($pesertas as $peserta)
                            <option value="{{ $peserta->id }}" {{ $penilaian->id_peserta == $peserta->id ? 'selected' : '' }}>
                                {{ $peserta->user->nama ?? '-' }}
                                @if($peserta->kategori_peserta)
                                    - {{ $peserta->kategori_peserta }}
                                @endif
                                @if($peserta->nama_tim)
                                    (Tim: {{ $peserta->nama_tim }})
                                @endif
                                @if($peserta->asal_sekolah)
                                    - {{ $peserta->asal_sekolah }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Aspek Penilaian</label>
                    <input type="text" name="aspek" value="{{ old('aspek', $penilaian->aspek) }}" class="w-full border p-2 rounded" required>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Skor</label>
                    <input type="number" name="skor" step="0.01" min="0" max="100" value="{{ old('skor', $penilaian->skor) }}" class="w-full border p-2 rounded" required>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Komentar (Opsional)</label>
                    <textarea name="komentar" class="w-full border p-2 rounded">{{ old('komentar', $penilaian->komentar) }}</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('panitia.penilaian.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
                    <button id="submitBtn" type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 flex items-center justify-center gap-2">
                        <span id="btnText">Simpan</span>
                        <svg id="btnSpinner" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnSpinner = document.getElementById('btnSpinner');

    form.addEventListener('submit', function () {
        // Disable tombol supaya tidak double submit
        submitBtn.disabled = true;

        // Tampilkan spinner
        btnText.textContent = 'Menyimpan...';
        btnSpinner.classList.remove('hidden');
    });
});
</script>
@endpush
