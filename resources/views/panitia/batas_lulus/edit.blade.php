@extends('panitia.layout.app')

@section('title', 'Edit Batas Lulus')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-bold text-blue-800 mb-6">Edit Batas Lulus</h2>

            {{-- Error Validation --}}
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('panitia.batas-lulus.update', $batas_lulus->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Pilih Lomba --}}
                <div>
                    <label class="block font-semibold mb-1">Lomba</label>
                    <select name="id_lomba" class="w-full border p-2 rounded" required>
                        <option value="">Pilih Lomba</option>
                        @foreach($lombas as $lomba)
                            <option value="{{ $lomba->id }}" {{ old('id_lomba', $batas_lulus->id_lomba) == $lomba->id ? 'selected' : '' }}>
                                {{ $lomba->nama_lomba }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Skor Minimum --}}
                <div>
                    <label class="block font-semibold mb-1">Skor Minimum</label>
                    <input type="number" name="skor_minimum" value="{{ old('skor_minimum', $batas_lulus->skor_minimum) }}"
                           class="w-full border p-2 rounded" step="0.01" min="0" max="100" required>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex justify-end gap-2">
                    <a href="{{ route('panitia.batas-lulus.index') }}" 
                       class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
                    <button id="submitBtn" type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 flex items-center justify-center gap-2">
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
