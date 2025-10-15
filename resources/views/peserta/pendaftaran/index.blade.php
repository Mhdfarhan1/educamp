@extends('peserta.layout.app')

@section('content')
    <div class="bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="mb-6">
                <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Daftar Lomba</h1>
                <p class="text-sm text-slate-500">Lihat semua lomba dan daftar sekarang.</p>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div id="success-alert" data-message="{{ session('success') }}"></div>
            @endif
            @if (session('error'))
                <div id="error-alert" data-message="{{ session('error') }}"></div>
            @endif

            <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
                <table class="min-w-full">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Nama Lomba</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Kategori</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Deskripsi</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Pendaftaran</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($lombas as $index => $lomba)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $lomba->nama_lomba }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $lomba->kategori ?? '-' }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ Str::limit($lomba->deskripsi, 50, '...') }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">
                                    {{ \Carbon\Carbon::parse($lomba->tanggal_pendaftaran_mulai)->format('d M Y') }} s/d
                                    {{ \Carbon\Carbon::parse($lomba->tanggal_pendaftaran_selesai)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if(in_array($lomba->id, $pendaftaranUser))
                                        <span
                                            class="px-3 py-1 text-xs font-semibold leading-tight text-green-700 bg-green-100 rounded-full">
                                            Sudah Terdaftar
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-xs font-semibold leading-tight text-blue-700 bg-blue-100 rounded-full">
                                            Belum Terdaftar
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if(!in_array($lomba->id, $pendaftaranUser))
                                        <a href="{{ route('peserta.pendaftaran.create') }}?id_lomba={{ $lomba->id }}"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                            Daftar
                                        </a>
                                    @endif
                                </td>
                        @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-500">
                                        <i class="fas fa-folder-open text-4xl mb-3"></i>
                                        <p>Belum ada lomba yang tersedia.</p>
                                    </td>
                                </tr>
                            @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Notifikasi toast
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: successAlert.dataset.message,
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }

            const errorAlert = document.getElementById('error-alert');
            if (errorAlert) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: errorAlert.dataset.message,
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }
        });
    </script>
@endpush