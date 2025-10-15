@extends('peserta.layout.app')

@section('title', 'Riwayat Pendaftaran Lomba')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-blue-800">Riwayat Pendaftaran Lomba</h1>
                <p class="mt-1 text-sm text-slate-500">Daftar semua lomba yang telah kamu daftarkan.</p>
            </div>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-md px-4 py-6">
            <table id="tableRiwayat" class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">No</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Nama Lomba</th>
                        <th class="py-3 px-5 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal Pendaftaran</th>
                        <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="py-3 px-5 text-center text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($pendaftaran as $index => $p)
                        @php
                            $statusColor = match ($p->status) {
                                'pending' => 'yellow',
                                'diterima' => 'green',
                                'ditolak' => 'red',
                                default => 'gray',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-5 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700 font-semibold">{{ $p->lomba->nama_lomba ?? '-' }}</td>
                            <td class="py-4 px-5 text-sm text-slate-700">{{ $p->created_at->format('d M Y H:i') }}</td>
                            <td class="py-4 px-5 text-center">
                                <span class="px-3 py-1 text-xs md:text-sm font-semibold rounded-full text-{{ $statusColor }}-700 bg-{{ $statusColor }}-100">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center">
                                <button data-modal-target="modal-{{ $p->id }}" class="text-blue-600 hover:text-blue-800 transition">
                                    <i class="fas fa-eye fa-lg"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <div id="modal-{{ $p->id }}" tabindex="-1"
                            class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-300">
                            <div class="bg-white rounded-3xl shadow-2xl max-w-3xl w-full p-8 relative transform scale-95 opacity-0 transition-all duration-300 overflow-y-auto max-h-[90vh]">
                                <!-- Close button -->
                                <button data-modal-hide="modal-{{ $p->id }}" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 hover:bg-gray-100 p-2 rounded-full transition">
                                    <i class="fas fa-times fa-lg"></i>
                                </button>

                                <!-- Header -->
                                <h3 class="text-3xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">
                                    Detail Pendaftaran
                                </h3>

                                <!-- Body -->
                                <div class="space-y-4 text-gray-700 text-lg">
                                    <p><strong>Nama Lomba:</strong> {{ $p->lomba->nama_lomba ?? '-' }}</p>
                                    <p><strong>Tanggal Pendaftaran:</strong> {{ $p->created_at->format('d M Y H:i') }}</p>

                                    @php
                                        $statusColors = ['pending' => 'yellow', 'diterima' => 'green', 'ditolak' => 'red'];
                                        $color = $statusColors[$p->status] ?? 'gray';
                                    @endphp
                                    <p><strong>Status:</strong>
                                        <span class="px-4 py-2 text-sm md:text-base font-semibold rounded-full text-{{ $color }}-700 bg-{{ $color }}-100">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </p>

                                    <p><strong>Keterangan:</strong> {{ $p->keterangan ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 px-5 text-slate-500">
                                <i class="fas fa-folder-open text-4xl mb-3"></i>
                                <p>Belum ada pendaftaran lomba.</p>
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
    $('[data-modal-target]').click(function () {
        const modalId = $(this).data('modal-target');
        const modal = $('#' + modalId);
        modal.removeClass('hidden');
        setTimeout(() => { modal.children('div').removeClass('scale-95 opacity-0'); }, 10);
    });

    $('[data-modal-hide]').click(function () {
        const modalId = $(this).data('modal-hide');
        const modal = $('#' + modalId);
        modal.children('div').addClass('scale-95 opacity-0');
        setTimeout(() => { modal.addClass('hidden'); }, 200);
    });

    // klik di luar modal untuk tutup
    $('[id^="modal-"]').click(function (e) {
        if (e.target === this) {
            $(this).children('div').addClass('scale-95 opacity-0');
            setTimeout(() => $(this).addClass('hidden'), 200);
        }
    });
});
</script>
@endpush
