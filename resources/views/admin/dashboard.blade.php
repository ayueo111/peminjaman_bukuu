@extends('layouts.admin')

@section('content')
    <div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #a855f7;">
        <h1 class="text-4xl font-bold drop-shadow-md" style="color: #ffffff;">Halo, {{ auth()->user()->name }}!</h1>
        <p class="mt-2 drop-shadow-sm" style="color: #ffffff;">Selamat datang di Dashboard Admin</p>
    </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition"
                style="background-color: #f5f3ff; border-left: 4px solid #8b5cf6;">
                <p class="text-sm font-semibold opacity-90" style="color: #5b21b6;">
                    Total Stok Buku
                </p>
                <p class="text-3xl font-bold mt-2" style="color: #1e1b4b;">
                    {{ \App\Models\Book::sum('stok') }}
                </p>
            </div>

            <div class="rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition"
                style="background-color: #f5f3ff; border-left: 4px solid #8b5cf6;">
                <p class="text-sm font-semibold opacity-90" style="color: #5b21b6;">
                    Total Peminjaman
                </p>
                <p class="text-3xl font-bold mt-2" style="color: #1e1b4b;">
                    {{ \App\Models\Loan::count() }}
                </p>
            </div>

            <div class="rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition"
                style="background-color: #f5f3ff; border-left: 4px solid #8b5cf6;">
                <p class="text-sm font-semibold opacity-90" style="color: #5b21b6;">
                    Buku Dipinjam
                </p>
                <p class="text-3xl font-bold mt-2" style="color: #1e1b4b;">
                    {{ \App\Models\Loan::whereNull('tanggal_kembali')->count() }}
                </p>
            </div>

            <div class="rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition"
                style="background-color: #ddd6fe; border-left: 4px solid #6d28d9;">
                <p class="text-sm font-semibold opacity-90" style="color: #4338ca;">
                    Total Pengguna
                </p>
                <p class="text-3xl font-bold mt-2" style="color: #1e1b4b;">
                    {{ \App\Models\User::count() }}
                </p>
            </div>
        </div>

    <!-- Pencarian Buku -->
    <div class="mb-8 rounded-lg p-6 shadow-lg" style="background-color: #ede9fe;">
        <h2 class="text-2xl font-bold mb-4" style="color: #4c1d95;">🔍 Cari Buku</h2>
        <div class="relative">
            <input type="text" id="bookSearchInput" placeholder="Ketik judul buku atau kategori..." 
                   class="w-full px-4 py-3 rounded-lg border-2 border-transparent focus:border-purple-400 focus:outline-none shadow-sm transition-all"
                   style="background-color: white; color: #1e1b4b;">
            <div class="absolute right-3 top-3 text-purple-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Katalog Buku (Hasil Pencarian) -->
    <div id="bookCatalogSection" class="rounded-lg shadow-lg p-6 mb-8 hidden" style="background-color: #f5f3ff;">
        <h2 class="text-2xl font-bold mb-4" style="color: #4c1d95;">📚 Hasil Pencarian</h2>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse" id="bookSearchTable">
                <thead style="background-color: #ddd6fe;">
                    <tr>
                        <th class="px-4 py-2 text-left" style="color: #4c1d95;">Foto</th>
                        <th class="px-4 py-2 text-left" style="color: #4c1d95;">Judul Buku</th>
                        <th class="px-4 py-2 text-left" style="color: #4c1d95;">Penulis</th>
                        <th class="px-4 py-2 text-left" style="color: #4c1d95;">Kategori</th>
                        <th class="px-4 py-2 text-left" style="color: #4c1d95;">Stok</th>
                        <th class="px-4 py-2 text-center" style="color: #4c1d95;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="bookSearchBody">
                    @foreach($books as $book)
                    <tr class="book-item border-b hover:bg-purple-50 transition-colors" style="background-color: #ffffff;" 
                        data-judul="{{ strtolower($book->judul) }}" 
                        data-kategori="{{ strtolower($book->category->nama_kategori ?? '') }}">
                        <td class="px-4 py-2">
                            @if($book->foto)
                                <img src="{{ asset('storage/' . $book->foto) }}" alt="{{ $book->judul }}" class="w-12 h-16 object-cover rounded shadow-sm">
                            @else
                                <div class="w-12 h-16 bg-gray-200 rounded flex items-center justify-center text-[10px] text-gray-500">No Image</div>
                            @endif
                        </td>
                        <td class="px-4 py-2 font-semibold" style="color: #1e1b4b;">{{ $book->judul }}</td>
                        <td class="px-4 py-2" style="color: #1e1b4b;">{{ $book->penulis }}</td>
                        <td class="px-4 py-2" style="color: #1e1b4b;">{{ $book->category->nama_kategori ?? '-' }}</td>
                        <td class="px-4 py-2" style="color: #1e1b4b;">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $book->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $book->stok }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('books.edit', $book->id) }}" 
                               class="inline-block px-3 py-1 rounded text-sm font-semibold transition bg-purple-600 text-white hover:bg-purple-700">
                                Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div id="noBookFound" class="hidden text-center py-8" style="color: #4c1d95;">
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

            if (searchInput) {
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
            }
        });
    </script>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-lg shadow-lg p-6" style="background-color: #ede9fe;">
            <h2 class="text-xl font-bold mb-4" style="color: #4c1d95;">Peminjaman Terbaru</h2>
            @php
                $loans = \App\Models\Loan::latest()->take(10)->get();
            @endphp
            <div class="relative">
                <div class="@if($loans->count() > 3) overflow-y-auto @else space-y-3 @endif" 
                     style="@if($loans->count() > 3) max-height: 280px; @endif">
                    <div class="@if($loans->count() > 3) space-y-3 pr-2 @else space-y-3 @endif">
                        @forelse($loans as $loan)
                            <div class="flex items-center justify-between p-3 rounded border border-purple-200" style="background-color: #ffffff;">
                                <div>
                                    <p class="font-semibold" style="color: #1e1b4b;">{{ $loan->user->name ?? 'User' }}</p>
                                    <p class="text-sm" style="color: #6d28d9;">{{ $loan->book->judul ?? 'Buku' }}</p>
                                </div>
                                <span class="text-xs font-semibold px-3 py-1 rounded-full" style="background-color: #c4b5fd; color: #4c1d95;">
                                    {{ $loan->tanggal_kembali ? 'Dikembalikan' : 'Dipinjam' }}
                                </span>
                            </div>
                        @empty
                            <p style="color: #4c1d95;" class="text-center py-4">Tidak ada peminjaman</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-lg shadow-lg p-6" style="background-color: #ede9fe;">
            <h2 class="text-xl font-bold mb-4" style="color: #4c1d95;">Buku Tersedia</h2>
            @php
                $books = \App\Models\Book::where('stok', '>', 0)->take(10)->get();
            @endphp
            <div class="relative">
                <div class="@if($books->count() > 3) overflow-y-auto @else space-y-3 @endif" 
                     style="@if($books->count() > 3) max-height: 280px; @endif">
                    <div class="@if($books->count() > 3) space-y-3 pr-2 @else space-y-3 @endif">
                        @forelse($books as $book)
                            <div class="flex items-center justify-between p-3 rounded border border-purple-200" style="background-color: #ffffff;">
                                <div>
                                    <p class="font-semibold" style="color: #1e1b4b;">{{ $book->judul }}</p>
                                    <p class="text-sm" style="color: #6d28d9;">Stok: {{ $book->stok }}</p>
                                </div>
                                <span class="text-xs font-semibold px-3 py-1 rounded-full" style="background-color: #c4b5fd; color: #4c1d95;">
                                    Tersedia
                                </span>
                            </div>
                        @empty
                            <p style="color: #4c1d95;" class="text-center py-4">Tidak ada buku tersedia</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection