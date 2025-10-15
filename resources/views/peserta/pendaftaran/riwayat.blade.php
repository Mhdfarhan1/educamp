@extends('peserta.layout.app')

@section('title', 'Riwayat Pendaftaran Lomba')

@section('content')
    <div class="bg-slate-50 min-h-screen py-12">
        <div class="max-w-5xl mx-auto bg-white shadow-2xl rounded-3xl p-8 border border-gray-200">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                <i class="fa-solid fa-clock-rotate-left text-blue-600"></i>
                <span>Riwayat Pendaftaran Lomba</span>
            </h2>

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-300 text-green-700 rounded-lg p-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if($riwayat->isEmpty())
                <p class="text-gray-600">Belum ada riwayat pendaftaran.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-collapse border border-gray-200 text-left">
                        <thead class="bg-blue-100">
                            <tr>
                                <th class="border border-gray-200 px-4 py-2">#</th>
                                <th class="border border-gray-200 px-4 py-2">Nama Lomba</th>
                                <th class="border border-gray-200 px-4 py-2">Asal Sekolah</th>
                                <th class="border border-gray-200 px-4 py-2">Kategori</th>
                                <th class="border border-gray-200 px-4 py-2">Nama Tim</th>
                                <th class="border border-gray-200 px-4 py-2">Bukti</th>
                                <th class="border border-gray-200 px-4 py-2">Status</th>
                                <th class="border border-gray-200 px-4 py-2">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-200 px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="border border-gray-200 px-4 py-2">{{ $item->lomba->nama_lomba }}</td>
                                    <td class="border border-gray-200 px-4 py-2">{{ $item->asal_sekolah }}</td>
                                    <td class="border border-gray-200 px-4 py-2 capitalize">{{ $item->kategori_peserta }}</td>
                                    <td class="border border-gray-200 px-4 py-2">{{ $item->nama_tim ?? '-' }}</td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        @if($item->bukti_pendaftaran)
                                            <a href="{{ asset('storage/' . $item->bukti_pendaftaran) }}" target="_blank"
                                                class="text-blue-600 hover:underline">Lihat</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2 capitalize">{{ $item->status }}</td>
                                    <td class="border border-gray-200 px-4 py-2">{{ $item->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection