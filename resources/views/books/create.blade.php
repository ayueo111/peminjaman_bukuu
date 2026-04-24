@extends('layouts.admin')

@section('content')
<!-- Header -->
<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">
        ➕ Tambah Buku
    </h1>
    <p class="mt-2 drop-shadow-sm" style="color: #374151;">
        Masukkan data buku baru ke dalam sistem
    </p>
</div>

<div class="max-w-4xl mx-auto p-8 rounded-lg shadow-lg" style="background-color: #DCEBFA;">
    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul Buku -->
            <div class="mb-4">
                <label for="judul" class="block font-bold mb-2" style="color: #374151;">Judul Buku</label>
                <input type="text" name="judul" id="judul"
                       class="w-full border-2 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-400"
                       style="background-color: #FFF7E6; border-color: #CDEDEA;"
                       value="{{ old('judul') }}" required>
            </div>

            <!-- Kategori -->
            <div class="mb-4">
                <label for="category_id" class="block font-bold mb-2" style="color: #374151;">Kategori</label>
                <select name="category_id" id="category_id" 
                        class="w-full border-2 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-400"
                        style="background-color: #FFF7E6; border-color: #CDEDEA;" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Penulis -->
            <div class="mb-4">
                <label for="penulis" class="block font-bold mb-2" style="color: #374151;">Penulis</label>
                <input type="text" name="penulis" id="penulis"
                       class="w-full border-2 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-400"
                       style="background-color: #FFF7E6; border-color: #CDEDEA;"
                       value="{{ old('penulis') }}" required>
            </div>

            <!-- Tahun Terbit -->
            <div class="mb-4">
                <label for="tahun" class="block font-bold mb-2" style="color: #374151;">Tahun Terbit</label>
                <input type="number" name="tahun" id="tahun"
                       class="w-full border-2 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-400"
                       style="background-color: #FFF7E6; border-color: #CDEDEA;"
                       value="{{ old('tahun') }}" required>
            </div>

            <!-- Stok -->
            <div class="mb-4">
                <label for="stok" class="block font-bold mb-2" style="color: #374151;">Jumlah Stok</label>
                <input type="number" name="stok" id="stok"
                       class="w-full border-2 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-400"
                       style="background-color: #FFF7E6; border-color: #CDEDEA;"
                       value="{{ old('stok') }}" min="0" required>
            </div>

            <!-- Foto Buku -->
            <div class="mb-4">
                <label for="foto" class="block font-bold mb-2" style="color: #374151;">Foto Buku</label>
                <input type="file" name="foto" id="foto"
                       class="w-full border-2 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-400"
                       style="background-color: #FFF7E6; border-color: #CDEDEA;"
                       accept="image/*">
                <p class="text-xs mt-1" style="color: #374151; opacity: 0.7;">Format: JPG, PNG, GIF. Max: 2MB</p>
            </div>

        </div>

        <div class="flex gap-4 mt-8">
            <button type="submit" class="flex-1 py-3 rounded-lg font-bold shadow-md transition transform hover:scale-105 text-white"
                    style="background-color: #2ecc71;">
                💾 Simpan Buku
            </button>
            <a href="{{ route('books.index') }}" 
               class="flex-1 py-3 rounded-lg font-bold shadow-md transition transform hover:scale-105 text-center"
               style="background-color: #CDEDEA; color: #374151;">
                ⬅️ Kembali
            </a>
        </div>
    </form>
</div>
@endsection