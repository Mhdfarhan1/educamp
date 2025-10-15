@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Data Panitia</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola semua akun panitia untuk login.</p>
            </div>
            <a href="{{ route('admin.panitia.create') }}"
               class="mt-4 sm:mt-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md">
                <i class="fas fa-plus"></i> Tambah Panitia
            </a>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div id="success-alert" data-message="{{ session('success') }}"></div>
        @endif

        <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
            <table id="tablePanitia" class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Nama</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Email</th>
                        <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($panitia as $index => $user)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $user->nama }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700">{{ $user->email }}</td>
                            <td class="py-4 px-5 text-center">
                                <div class="flex justify-center items-center gap-3">
                                    <a href="{{ route('admin.panitia.edit', $user->id) }}"
                                       class="text-yellow-500 hover:text-yellow-700 transition">
                                        <i class="fas fa-pen fa-lg"></i>
                                    </a>
                                    <form action="{{ route('admin.panitia.destroy', $user->id) }}" method="POST" class="deleteForm">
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
                            <td colspan="4" class="text-center py-12 px-5 text-slate-500">
                                <i class="fas fa-folder-open text-4xl mb-3"></i>
                                <p>Belum ada data panitia.</p>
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

    // Delete confirmation
    $('.deleteForm').on('submit', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Hapus data?',
            text: "Akun panitia akan dihapus permanen!",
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
