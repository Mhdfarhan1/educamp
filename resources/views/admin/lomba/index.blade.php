@extends('layouts.app')

@section('content')
    <div class="bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Data Lomba</h1>
                    <p class="mt-1 text-sm text-slate-500">Kelola semua lomba yang terdaftar.</p>
                </div>
                <a href="{{ route('admin.lomba.create') }}"
                    class="mt-4 sm:mt-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md">
                    <i class="fas fa-plus"></i> Tambah Lomba
                </a>
            </div>

            {{-- [PERBAIKAN] Menyimpan pesan notifikasi di elemen HTML yang tidak terlihat --}}
            @if (session('success'))
                <div id="success-alert" data-message="{{ session('success') }}"></div>
            @endif


            <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
                <table id="tableLomba" class="min-w-full">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Nama Lomba</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Kategori</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Deskripsi</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Pendaftaran</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Pelaksanaan</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Tempat</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Panitia</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($lomba as $index => $item)
                            @php
                                $statusColor = match ($item->status) {
                                    'dibuka' => 'green',
                                    'ditutup' => 'yellow',
                                    'selesai' => 'gray',
                                    default => 'gray',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $item->nama_lomba }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $item->kategori ?? '-' }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ Str::limit($item->deskripsi, 50, '...') }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pendaftaran_mulai)->format('d M Y') }} s/d
                                    {{ \Carbon\Carbon::parse($item->tanggal_pendaftaran_selesai)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} s/d
                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $item->tempat ?? '-' }}</td>
                                <td class="py-4 px-5 text-center">
                                    <span class="px-3 py-1 text-xs font-semibold leading-tight
                                            text-{{ $statusColor }}-700 bg-{{ $statusColor }}-100 rounded-full">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-center text-sm text-slate-700">{{ $item->panitia->name ?? '-' }}</td>
                                <td class="py-4 px-5 text-center">
                                    <div class="flex justify-center items-center gap-3">
                                        <a href="{{ route('admin.lomba.edit', $item->id) }}"
                                            class="text-yellow-500 hover:text-yellow-700 transition">
                                            <i class="fas fa-pen fa-lg"></i>
                                        </a>
                                        <form action="{{ route('admin.lomba.destroy', $item->id) }}" method="POST"
                                            class="deleteForm">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                                <i class="fas fa-trash fa-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-12 px-5 text-slate-500">
                                    <i class="fas fa-folder-open text-4xl mb-3"></i>
                                    <p>Belum ada data lomba.</p>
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


            // 🚨 Delete confirmation
            $('.deleteForm').on('submit', function (e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Hapus data?',
                    text: "Data lomba akan dihapus permanen!",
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

            // delete sukses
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
            // delete error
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