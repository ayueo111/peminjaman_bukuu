@extends('layouts.siswa')

@section('content')

<!-- Header -->
<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">
        Halo, {{ auth()->user()->name }}! 👋
    </h1>
    <p class="mt-2 drop-shadow-sm" style="color: #374151;">
        Selamat datang di sistem peminjaman buku
    </p>
</div>

@php
    $overdueLoansCount = \App\Models\Loan::where('user_id', auth()->id())
        ->where('status', 'approved')
        ->whereNotNull('tanggal_kembali_target')
        ->where('tanggal_kembali_target', '<', now())
        ->count();
@endphp

@if($overdueLoansCount > 0)
<div class="mb-8 rounded-lg p-6 shadow-lg flex items-center gap-4" style="background-color: #FFE5E5; border: 2px solid #FF6B6B;">
    <span class="text-4xl">⚠️</span>
    <div>
        <h2 class="text-xl font-bold" style="color: #C92A2A;">Peringatan Terlambat!</h2>
        <p style="color: #C92A2A;">Anda memiliki <strong>{{ $overdueLoansCount }}</strong> buku yang terlambat dikembalikan. Anda tidak dapat meminjam buku baru sampai buku tersebut dikembalikan.</p>
    </div>
</div>
@endif

<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <!-- Total Buku Tersedia -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">📚 Total Buku Tersedia</p>
        <p class="text-3xl font-bold mt-2" style="color: #374151;">
            {{ $totalBukuTersedia }}
        </p>
    </div>

    <!-- Total Peminjaman -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">📊 Total Peminjaman</p>
        <p class="text-3xl font-bold mt-2" style="color: #374151;">
            {{ \App\Models\Loan::where('user_id', auth()->id())->count() }}
        </p>
    </div>

    <!-- Sudah Dikembalikan -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">✅ Sudah Dikembalikan</p>
        <p class="text-3xl font-bold mt-2" style="color: #374151;">
            {{ \App\Models\Loan::where('user_id', auth()->id())
                ->whereNotNull('tanggal_kembali')
                ->count() }}
        </p>
    </div>


</div>

<!-- Pencarian Buku -->
<div class="mb-8 rounded-lg p-6 shadow-lg" style="background-color: #CDEDEA;">
    <h2 class="text-2xl font-bold mb-4" style="color: #374151;">🔍 Cari Buku</h2>
    <div class="relative">
        <input type="text" id="bookSearchInput" placeholder="Ketik judul buku atau kategori..." 
               class="w-full px-4 py-3 rounded-lg border-2 border-transparent focus:border-blue-400 focus:outline-none shadow-sm transition-all"
               style="background-color: white; color: #374151;">
        <div class="absolute right-3 top-3 text-gray-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Katalog Buku (Hasil Pencarian) -->
<div id="bookCatalogSection" class="rounded-lg shadow-lg p-6 mb-8 hidden" style="background-color: #DCEBFA;">
    <h2 class="text-2xl font-bold mb-4" style="color: #374151;">📚 Hasil Pencarian</h2>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse" id="bookSearchTable">
            <thead style="background-color: #CDEDEA;">
                <tr>
                    <th class="px-4 py-2 text-left" style="color: #374151;">Foto</th>
                    <th class="px-4 py-2 text-left" style="color: #374151;">Judul Buku</th>
                    <th class="px-4 py-2 text-left" style="color: #374151;">Penulis</th>
                    <th class="px-4 py-2 text-left" style="color: #374151;">Kategori</th>
                    <th class="px-4 py-2 text-left" style="color: #374151;">Stok</th>
                    <th class="px-4 py-2 text-center" style="color: #374151;">Aksi</th>
                </tr>
            </thead>
            <tbody id="bookSearchBody">
                @foreach($books as $book)
                <tr class="book-item border-b hover:bg-blue-50 transition-colors" style="background-color: #FFF7E6;" 
                    data-judul="{{ strtolower($book->judul) }}" 
                    data-kategori="{{ strtolower($book->category->nama_kategori ?? '') }}">
                    <td class="px-4 py-2">
                        @if($book->foto)
                            <img src="{{ asset('storage/' . $book->foto) }}" alt="{{ $book->judul }}" class="w-12 h-16 object-cover rounded shadow-sm">
                        @else
                            <div class="w-12 h-16 bg-gray-200 rounded flex items-center justify-center text-[10px] text-gray-500">No Image</div>
                        @endif
                    </td>
                    <td class="px-4 py-2 font-semibold" style="color: #374151;">{{ $book->judul }}</td>
                    <td class="px-4 py-2" style="color: #374151;">{{ $book->penulis }}</td>
                    <td class="px-4 py-2" style="color: #374151;">{{ $book->category->nama_kategori ?? '-' }}</td>
                    <td class="px-4 py-2" style="color: #374151;">
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $book->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $book->stok }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-center">
                        @if($book->stok > 0)
                        <a href="{{ route('siswa.loans.create', ['book_id' => $book->id]) }}" 
                           class="inline-block px-3 py-1 rounded text-sm font-semibold transition bg-blue-500 text-white hover:bg-blue-600">
                            Pinjam
                        </a>
                        @else
                        <span class="text-gray-400 text-sm italic">Habis</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div id="noBookFound" class="hidden text-center py-8" style="color: #374151;">
            <p class="text-lg italic">Buku tidak ditemukan...</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('bookSearchInput');
        const catalogSection = document.getElementById('bookCatalogSection');
        const searchBody = document.getElementById('bookSearchBody');
        const bookItems = document.querySelectorAll('.book-item');
        const noBookFound = document.getElementById('noBookFound');
        const searchTable = document.getElementById('bookSearchTable');

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            
            if (query.length > 0) {
                catalogSection.classList.remove('hidden');
                let foundCount = 0;

                bookItems.forEach(item => {
                    const judul = item.getAttribute('data-judul');
                    const kategori = item.getAttribute('data-kategori');

                    if (judul.includes(query) || kategori.includes(query)) {
                        item.style.display = '';
                        foundCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (foundCount === 0) {
                    searchTable.classList.add('hidden');
                    noBookFound.classList.remove('hidden');
                } else {
                    searchTable.classList.remove('hidden');
                    noBookFound.classList.add('hidden');
                }
            } else {
                catalogSection.classList.add('hidden');
            }
        });
    });
</script>

<!-- Peminjaman Saya -->
<div class="rounded-lg shadow-lg p-6 mb-8" style="background-color: #DCEBFA;">
    <h2 class="text-2xl font-bold mb-4" style="color: #374151;">📋 Peminjaman Saya</h2>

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
                        <th class="px-4 py-2 text-left" style="color: #374151;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myLoans as $loan)
                    <tr class="border-b hover:" style="background-color: #FFF7E6;">
                        <td class="px-4 py-2" style="color: #374151;">{{ $loan->book->judul ?? '-' }}</td>
                        <td class="px-4 py-2" style="color: #374151;">{{ $loan->jumlah }}</td>
                        <td class="px-4 py-2" style="color: #374151;">{{ $loan->tanggal_pinjam }}</td>
                        <td class="px-4 py-2">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #CDEDEA; color: #374151;">Dipinjam</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-8" style="color: #374151;">
            <p class="text-lg">Tidak ada peminjaman aktif</p>
            <p class="text-sm mt-2">Anda dapat memulai peminjaman buku melalui halaman peminjaman</p>
        </div>
    @endif
</div>

</div>

@endsection
