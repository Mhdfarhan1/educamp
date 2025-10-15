@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Set Waktu Pendaftaran</h1>
                <p class="mt-1 text-sm text-slate-500">Atur waktu pendaftaran global untuk semua lomba.</p>
            </div>
            <a href="{{ route('admin.countdown.create') }}"
                class="mt-4 sm:mt-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md">
                <i class="fas fa-plus"></i> Tambah Waktu
            </a>
        </div>

        @if (session('success'))
            <div id="success-alert" data-message="{{ session('success') }}"></div>
        @endif

        <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
            <table id="tableCountdown" class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Judul Event</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Deskripsi</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal Mulai</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal Selesai</th>
                        <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($countdowns as $index => $item)
                        @php
                            $statusColor = $item->status == 'aktif' ? 'green' : 'gray';
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $item->judul_event }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700">{{ Str::limit($item->deskripsi, 50, '...') }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700">
                                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y H:i') }}
                            </td>
                            <td class="py-4 px-5 text-sm text-slate-700">
                                {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y H:i') }}
                            </td>
                            <td class="py-4 px-5 text-center">
                                <span class="px-3 py-1 text-xs font-semibold leading-tight
                                        text-{{ $statusColor }}-700 bg-{{ $statusColor }}-100 rounded-full">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center">
                                <div class="flex justify-center items-center gap-3">
                                    <a href="{{ route('admin.countdown.edit', $item->id) }}"
                                        class="text-yellow-500 hover:text-yellow-700 transition">
                                        <i class="fas fa-pen fa-lg"></i>
                                    </a>
                                    <form action="{{ route('admin.countdown.destroy', $item->id) }}" method="POST"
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
                            <td colspan="7" class="text-center py-12 px-5 text-slate-500">
                                <i class="fas fa-folder-open text-4xl mb-3"></i>
                                <p>Belum ada data waktu countdown.</p>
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
            title: 'Hapus data?',
            text: "Data waktu akan dihapus permanen!",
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

    // Notifikasi sukses/error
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
