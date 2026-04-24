@extends('layouts.siswa')

@section('content')

<!-- Header -->
<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">
        📋 Peminjaman Saya
    </h1>
    <p class="mt-2 drop-shadow-sm" style="color: #374151;">
        Kelola peminjaman dan pengembalian buku Anda
    </p>
</div>

<!-- Tombol Ajukan Pinjaman -->
<div class="mb-6">
    <a href="{{ route('siswa.loans.create') }}" 
       class="inline-block px-6 py-2 rounded font-semibold transition"
       style="background-color: #CDEDEA; color: #374151;">
        ➕ Ajukan Pinjaman Baru
    </a>
</div>

<!-- Peminjaman Aktif -->
<div class="rounded-lg shadow-lg p-6 mb-8" style="background-color: #DCEBFA;">
    <h2 class="text-2xl font-bold mb-4" style="color: #374151;">📦 Peminjaman Aktif</h2>

    @php
        $myLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->whereNull('tanggal_kembali')
            ->with('book')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();
    @endphp

    @if($myLoans->count())
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead style="background-color: #CDEDEA;">
                    <tr>
                        <th class="px-4 py-2 text-left" style="color: #374151;">Buku</th>
                        <th class="px-4 py-2 text-left" style="color: #374151;">Jumlah</th>
                        <th class="px-4 py-2 text-left" style="color: #374151;">Tanggal Pinjam</th>
                        <th class="px-4 py-2 text-left" style="color: #374151;">Batas Kembali</th>
                        <th class="px-4 py-2 text-center" style="color: #374151;">Status</th>
                        <th class="px-4 py-2 text-center" style="color: #374151;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myLoans as $loan)
                    <tr class="border-b" style="background-color: #FFF7E6;">
                        <td class="px-4 py-2" style="color: #374151;">{{ $loan->book->judul ?? '-' }}</td>
                        <td class="px-4 py-2" style="color: #374151;">{{ $loan->jumlah }}</td>
                        <td class="px-4 py-2" style="color: #374151;">{{ $loan->tanggal_pinjam }}</td>
                        <td class="px-4 py-2" style="color: #374151;">
                            @if($loan->tanggal_kembali_target)
                                <strong style="color: #0891b2;">{{ $loan->tanggal_kembali_target }}</strong>
                            @else
                                <span style="color: #9CA3AF; font-style: italic;">Belum disetujui</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center">
                            @if($loan->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #FEF3C7; color: #92400E;">
                                    ⏳ Menunggu Approval
                                </span>
                            @elseif($loan->status === 'approved')
                                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #CDEDEA; color: #374151;">
                                    ✓ Disetujui
                                </span>
                            @elseif($loan->status === 'waiting_return')
                                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #DBEAFE; color: #1e40af;">
                                    ⏳ Menunggu Verifikasi Kembali
                                </span>
                            @elseif($loan->status === 'rejected')
                                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #FCA5A5; color: #7F1D1D;">
                                    ✗ Ditolak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #CDEDEA; color: #374151;">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center">
                            @if($loan->status === 'approved')
                                <form action="{{ route('siswa.loans.return-request', $loan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition">
                                        Kembalikan Buku
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm italic">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-8" style="color: #374151;">
            <p class="text-lg">Tidak ada peminjaman aktif</p>
        </div>
    @endif
</div>

@endsection
