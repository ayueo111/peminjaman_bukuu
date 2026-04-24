@extends('layouts.siswa')

@section('content')

<!-- Header -->
<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">
        📦 Daftar Buku
    </h1>
    <p class="mt-2 drop-shadow-sm" style="color: #374151;">
        Lihat daftar buku yang tersedia untuk dipinjam
    </p>
</div>

<!-- Books List -->
<div class="overflow-x-auto rounded-lg shadow-lg" style="background-color: #DCEBFA;">
    <table class="w-full border-collapse">
        <thead style="background-color: #CDEDEA;">
            <tr>
                <th class="px-4 py-3 text-left" style="color: #374151;">Foto</th>
                <th class="px-4 py-3 text-left" style="color: #374151;">Kode</th>
                <th class="px-4 py-3 text-left" style="color: #374151;">Judul Buku</th>
                <th class="px-4 py-3 text-left" style="color: #374151;">Kategori</th>
                <th class="px-4 py-3 text-left" style="color: #374151;">Penulis</th>
                <th class="px-4 py-3 text-left" style="color: #374151;">Tahun</th>
                <th class="px-4 py-3 text-center" style="color: #374151;">Stok Tersedia</th>
                <th class="px-4 py-3 text-center" style="color: #374151;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr class="border-b" style="background-color: #FFF7E6;">
                <td class="px-4 py-3">
                    @if($book->foto)
                        <img src="{{ asset('storage/' . $book->foto) }}" alt="{{ $book->judul }}" class="w-12 h-16 object-cover rounded shadow-sm">
                    @else
                        <div class="w-12 h-16 bg-gray-200 rounded flex items-center justify-center text-[10px] text-gray-500">No Image</div>
                    @endif
                </td>
                <td class="px-4 py-3" style="color: #374151;">{{ $book->kode_buku }}</td>
                <td class="px-4 py-3 font-semibold" style="color: #374151;">{{ $book->judul }}</td>
                <td class="px-4 py-3" style="color: #374151;">{{ $book->category->nama_kategori ?? '-' }}</td>
                <td class="px-4 py-3" style="color: #374151;">{{ $book->penulis }}</td>
                <td class="px-4 py-3" style="color: #374151;">{{ $book->tahun }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="px-3 py-1 rounded-full font-semibold text-sm" 
                          style="background-color: {{ $book->stok > 0 ? '#CDEDEA' : '#EEF4FF' }}; color: #374151;">
                        {{ $book->stok }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center">
                    @if($book->stok > 0)
                    <a href="{{ route('siswa.loans.create', ['book_id' => $book->id]) }}" 
                       class="inline-block px-3 py-1 rounded text-sm font-semibold transition"
                       style="background-color: #CDEDEA; color: #374151;">
                        Pinjam
                    </a>
                    @else
                    <span class="inline-block px-3 py-1 rounded text-sm font-semibold" style="background-color: #EEF4FF; color: #374151;">
                        Habis
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-8" style="color: #374151;">
                    <p class="text-lg font-semibold">Tidak ada buku tersedia</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
