@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">
                📦 Data Buku
            </h1>
            <p class="mt-2 drop-shadow-sm" style="color: #374151;">
                Kelola daftar buku yang tersedia di perpustakaan
            </p>
        </div>
        <a href="{{ route('books.create') }}"
           class="inline-block px-6 py-3 rounded-lg font-bold shadow-md transition transform hover:scale-105"
           style="background-color: #FFF7E6; color: #374151;">
           + Tambah Buku
        </a>
    </div>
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
                <th class="px-4 py-3 text-center" style="color: #374151;">Stok</th>
                <th class="px-4 py-3 text-center" style="color: #374151;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr class="border-b" style="background-color: #FFF7E6;">
                <td class="px-4 py-3">
                    @if($book->foto)
                        <img src="{{ asset('storage/' . $book->foto) }}" alt="{{ $book->judul }}" class="w-16 h-20 object-cover rounded shadow-sm">
                    @else
                        <div class="w-16 h-20 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No Image</div>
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
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('books.edit', $book->id) }}"
                           class="inline-block px-3 py-1 rounded text-sm font-semibold transition"
                           style="background-color: #CDEDEA; color: #374151;">
                            Edit
                        </a>
                        <button onclick="openDeleteModal('{{ $book->id }}', '{{ $book->judul }}')"
                                class="inline-block px-3 py-1 rounded text-sm font-semibold transition text-white"
                                style="background-color: #e74c3c;">
                            Hapus
                        </button>
                    </div>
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

<!-- Modal Delete -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="rounded-lg shadow-2xl p-6 max-w-sm mx-4" style="background-color: #DCEBFA; border: 4px solid #CDEDEA;">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold" style="color: #374151;">Konfirmasi Hapus</h2>
            <button onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
        </div>
        <p class="mb-6" style="color: #374151;">Yakin ingin menghapus buku <strong id="bookName"></strong>?</p>
        <div class="flex gap-3">
            <form id="deleteForm" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full py-2 rounded font-semibold transition text-white" style="background-color: #e74c3c;">
                    Hapus
                </button>
            </form>
            <button onclick="closeDeleteModal()" class="flex-1 py-2 rounded font-semibold transition" style="background-color: #CDEDEA; color: #374151;">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id, name) {
        document.getElementById('bookName').textContent = name;
        document.getElementById('deleteForm').action = `/books/${id}`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>

@endsection
