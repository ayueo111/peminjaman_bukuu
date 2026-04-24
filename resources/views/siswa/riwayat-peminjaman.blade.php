@extends('layouts.siswa')

@section('content')
<div class="p-6" style="background-color: #FFF7E6;">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">📚 Riwayat Peminjaman</h1>
            <p class="text-gray-600">Lihat semua peminjaman Anda yang sudah dikembalikan</p>
        </div>

        <!-- Tabel Riwayat -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if ($historyLoans->count() > 0)
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Buku</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Jumlah</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Target Kembali</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal Kembali</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-center">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Denda (Buku Hilang)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($historyLoans as $loan)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $loan->book->judul ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loan->jumlah }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loan->tanggal_kembali_target ? \Carbon\Carbon::parse($loan->tanggal_kembali_target)->format('d M Y') : '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-center">
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Selesai</span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($loan->status_buku === 'hilang')
                                        <span class="text-red-600 font-bold">Rp {{ number_format($loan->denda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-8 text-center text-gray-500">
                    <p>Belum ada riwayat peminjaman</p>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if ($historyLoans->hasPages())
            <div class="mt-8">
                {{ $historyLoans->links() }}
            </div>
        @endif

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('siswa.loans.index') }}" class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white font-semibold rounded-lg transition">
                ← Kembali
            </a>
        </div>
    </div>
</div>
@endsection
