@extends('panitia.layout.app')

@section('title', 'Data Sertifikat')

@section('content')
    <div class="bg-slate-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Data Sertifikat</h1>
                    <p class="mt-1 text-sm text-slate-500">Kelola semua sertifikat peserta EduChamp.</p>
                </div>
                <a href="{{ route('panitia.sertifikat.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Tambah Sertifikat
                </a>
            </div>

            @if(session('success'))
                <div id="success-alert" data-message="{{ session('success') }}"></div>
            @endif

            <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
                <table id="tableSertifikat" class="min-w-full">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Peserta</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Lomba</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">File</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal Cetak
                            </th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($sertifikats as $index => $s)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">
                                    {{ $s->peserta->user->nama ?? '-' }}
                                    @if($s->peserta->nama_tim)
                                        <br><small class="text-slate-400">Tim: {{ $s->peserta->nama_tim }}</small>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $s->lomba->nama_lomba ?? '-' }}
                                </td>
                                @php
                                    $ext = pathinfo($s->nama_file, PATHINFO_EXTENSION);
                                    $iconClass = match (strtolower($ext)) {
                                        'pdf' => 'fas fa-file-pdf text-red-500',
                                        'doc', 'docx' => 'fas fa-file-word text-blue-500',
                                        'xls', 'xlsx' => 'fas fa-file-excel text-green-500',
                                        'png', 'jpg', 'jpeg', 'gif' => 'fas fa-file-image text-yellow-500',
                                        'txt' => 'fas fa-file-alt text-gray-500',
                                        default => 'fas fa-file text-gray-400',
                                    };
                                @endphp

                                <td class="py-4 px-5 text-sm text-blue-600 font-medium flex items-center gap-2">
                                    <i class="{{ $iconClass }}"></i>
                                    <a href="{{ asset('storage/sertifikats/' . $s->nama_file) }}" target="_blank"
                                        class="hover:underline">
                                        Lihat File
                                    </a>
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">
                                    {{ \Carbon\Carbon::parse($s->tanggal_cetak)->format('d M Y, H:i') }}</td>
                                <td class="py-4 px-5 text-center">
                                    <a href="{{ route('panitia.sertifikat.edit', $s->id) }}"
                                        class="text-yellow-500 hover:text-yellow-700 mr-2">
                                        <i class="fas fa-edit fa-lg"></i>
                                    </a>
                                    <form action="{{ route('panitia.sertifikat.destroy', $s->id) }}" method="POST"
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
                                <td colspan="6" class="text-center py-12 px-5 text-slate-500">
                                    <i class="fas fa-folder-open text-4xl mb-3"></i>
                                    <p>Belum ada data sertifikat.</p>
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
                    title: 'Hapus sertifikat?',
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
        });
    </script>
@endpush