@extends('panitia.layout.app')

@section('title', 'Data Penilaian')

@section('content')
    <div class="bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Data Penilaian</h1>
                    <p class="mt-1 text-sm text-slate-500">Kelola semua penilaian peserta EduChamp.</p>
                </div>
                <a href="{{ route('panitia.penilaian.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Tambah Penilaian</a>
            </div>

            @if(session('success'))
                <div id="success-alert" data-message="{{ session('success') }}"></div>
            @endif

            <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
                <table id="tablePenilaian" class="min-w-full">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Lomba</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Peserta</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Aspek</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Skor</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <!-- Tambah -->
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Komentar</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($penilaians as $index => $p)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $p->lomba->nama_lomba ?? '-' }}
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">
                                    {{ $p->peserta->user->nama ?? '-' }}
                                    @if($p->peserta->kategori_peserta)
                                        <br><small class="text-slate-400">({{ $p->peserta->kategori_peserta }})</small>
                                    @endif
                                    @if($p->peserta->nama_tim)
                                        <br><small class="text-slate-400">Tim: {{ $p->peserta->nama_tim }}</small>
                                    @endif
                                    @if($p->peserta->asal_sekolah)
                                        <br><small class="text-slate-400">{{ $p->peserta->asal_sekolah }}</small>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $p->aspek }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $p->skor }}</td>
                                <td class="py-4 px-5 text-sm font-semibold">
                                    @php
                                        $batas = $batasLulus[$p->id_lomba]->skor_minimum ?? null;
                                    @endphp
                                    @if($batas !== null)
                                        @if($p->skor >= $batas)
                                            <span
                                                class="inline-block px-3 py-1 text-sm font-medium text-green-800 bg-green-100 rounded-full">
                                                Lulus
                                            </span>
                                        @else
                                            <span
                                                class="inline-block px-3 py-1 text-sm font-medium text-red-800 bg-red-100 rounded-full">
                                                Tidak Lulus
                                            </span>
                                        @endif
                                    @else
                                        <span
                                            class="inline-block px-3 py-1 text-sm font-medium text-gray-700 bg-gray-200 rounded-full">
                                            -
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $p->komentar ?? '-' }}</td>
                                <td class="py-4 px-5 text-center">
                                    <a href="{{ route('panitia.penilaian.edit', $p->id) }}"
                                        class="text-yellow-500 hover:text-yellow-700 mr-2">
                                        <i class="fas fa-edit fa-lg"></i>
                                    </a>
                                    <form action="{{ route('panitia.penilaian.destroy', $p->id) }}" method="POST"
                                        class="deleteForm inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                            <i class="fas fa-trash fa-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-12 px-5 text-slate-500">
                                    <i class="fas fa-folder-open text-4xl mb-3"></i>
                                    <p>Belum ada data penilaian.</p>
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
        $(document).ready(function () {
            // Konfirmasi hapus
            $('.deleteForm').on('submit', function (e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Hapus data penilaian?',
                    text: "Data ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Notifikasi sukses
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: @json(session('success')),
                    timer: 3000,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true,
                    timerProgressBar: true,
                });
            @endif

            // Notifikasi error
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    timer: 3000,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true,
                    timerProgressBar: true,
                });
            @endif
            });
    </script>
@endpush