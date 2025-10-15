@extends('panitia.layout.app')

@section('content')
    <div class="bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Verifikasi Peserta Lomba</h1>
                    <p class="mt-1 text-sm text-slate-500">Kelola dan verifikasi peserta yang telah mendaftar lomba.</p>
                </div>
            </div>

            {{-- ✅ Notifikasi --}}
            @if (session('success'))
                <div id="success-alert" data-message="{{ session('success') }}"></div>
            @endif

            <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
                <table id="tablePeserta" class="min-w-full">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Nama Peserta</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Lomba</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Asal Sekolah</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Kategori</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Nama Tim</th>
                            <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Bukti</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($peserta as $index => $item)
                            @php
                                $statusColor = match ($item->status) {
                                    'terdaftar' => 'yellow',
                                    'disetujui' => 'green',
                                    'ditolak' => 'red',
                                    default => 'gray',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $item->user->nama ?? '-' }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $item->lomba->nama_lomba ?? '-' }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $item->asal_sekolah }}</td>
                                <td class="py-4 px-5 text-sm capitalize text-slate-700">{{ $item->kategori_peserta }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $item->nama_tim ?? '-' }}</td>
                                <td class="py-4 px-5 text-sm text-center">
                                    @if($item->bukti_pendaftaran)
                                        <a href="{{ asset('storage/' . $item->bukti_pendaftaran) }}" target="_blank"
                                            class="text-blue-600 hover:underline">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-xs italic">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <span class="px-3 py-1 text-xs font-semibold leading-tight
                                                    text-{{ $statusColor }}-700 bg-{{ $statusColor }}-100 rounded-full">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="flex justify-center items-center gap-3 relative">
                                        {{-- 🔍 Lihat Detail --}}
                                        <a href="{{ route('panitia.peserta.show', $item->id) }}"
                                            class="text-blue-500 hover:text-blue-700 transition" title="Lihat Detail">
                                            <i class="fas fa-eye fa-lg"></i>
                                        </a>

                                        {{-- ✅ Jika status masih terdaftar --}}
                                        @if($item->status == 'terdaftar')
                                            <form action="{{ route('panitia.peserta.update', $item->id) }}" method="POST"
                                                class="inline updateStatusForm">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" class="text-green-500 hover:text-green-700 transition"
                                                    title="Setujui Peserta">
                                                    <i class="fas fa-check-circle fa-lg"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('panitia.peserta.update', $item->id) }}" method="POST"
                                                class="inline updateStatusForm">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" class="text-red-500 hover:text-red-700 transition"
                                                    title="Tolak Peserta">
                                                    <i class="fas fa-times-circle fa-lg"></i>
                                                </button>
                                            </form>

                                            {{-- 🔁 Jika sudah disetujui/ditolak, tampilkan menu ubah status --}}
                                        @else
                                            <button class="text-gray-500 hover:text-blue-600 transition dropdown-toggle"
                                                title="Ubah Status">
                                                <i class="fas fa-ellipsis-h fa-lg"></i>
                                            </button>
                                            <div
                                                class="hidden absolute right-0 mt-8 bg-white border rounded-lg shadow-md py-2 z-10 w-48 dropdown-menu">
                                                <form action="{{ route('panitia.peserta.update', $item->id) }}" method="POST"
                                                    class="updateStatusForm">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="terdaftar">
                                                    <button type="submit"
                                                        class="block w-full text-left px-4 py-2 text-sm hover:bg-slate-100 text-slate-600">
                                                        Kembalikan ke Terdaftar
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-12 px-5 text-slate-500">
                                    <i class="fas fa-folder-open text-4xl mb-3"></i>
                                    <p>Belum ada peserta lomba.</p>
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
            // ✅ DataTables
            $('#tablePeserta').DataTable({
                responsive: true,
                pageLength: 10,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari peserta...",
                },
                columnDefs: [{ orderable: false, targets: -1 }],
            });

            // 🚨 Konfirmasi Update Status
            $(document).on('submit', '.updateStatusForm', function (e) {
                e.preventDefault();
                const form = this;
                const status = $(form).find('input[name="status"]').val();
                const actionText = status === 'disetujui'
                    ? 'Setujui peserta ini?'
                    : status === 'ditolak'
                        ? 'Tolak peserta ini?'
                        : 'Kembalikan status ke "Terdaftar"?';
                const confirmColor =
                    status === 'disetujui' ? '#16a34a' :
                        status === 'ditolak' ? '#dc2626' : '#2563eb';

                Swal.fire({
                    title: 'Konfirmasi',
                    text: actionText,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: confirmColor,
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            // 🔽 Dropdown toggle
            $(document).on('click', '.dropdown-toggle', function (e) {
                e.stopPropagation();
                const menu = $(this).next('.dropdown-menu');
                $('.dropdown-menu').not(menu).addClass('hidden');
                menu.toggleClass('hidden');
            });

            // Tutup dropdown jika klik di luar
            $(document).on('click', function () {
                $('.dropdown-menu').addClass('hidden');
            });

            // ✅ Notifikasi
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: @json(session('success')),
                    timer: 2500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end',
                    timerProgressBar: true,
                });
            @endif
        });
    </script>
@endpush