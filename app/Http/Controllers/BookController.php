<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['category', 'loans' => function ($query) {
            $query->where('status', 'approved')->whereNull('tanggal_kembali');
        }])->get();

        foreach ($books as $book) {
            $jumlahDipinjam = $book->loans->sum('jumlah');
            $book->buku_dipinjam = $jumlahDipinjam;
            $book->stok_tersedia = $book->stok; // stok di db adalah stok yang tersedia
            $book->total_stok = $book->stok + $jumlahDipinjam;
        }

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'category_id' => 'required|exists:categories,id',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('books', 'public');
        }

        $book = Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
            'category_id' => $request->category_id,
            'stok' => $request->stok,
            'harga' => 0,
            'foto' => $fotoPath,
        ]);

        ActivityHelper::log('CREATE_BUKU', "Tambah buku: {$request->judul}");

        return redirect()->route('books.index')->with('success', 'Data buku berhasil ditambahkan dengan Kode: ' . $book->kode_buku);
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'category_id' => 'required|exists:categories,id',
            'stok' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
            'category_id' => $request->category_id,
            'stok' => $request->stok,
        ];

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($book->foto && \Storage::disk('public')->exists($book->foto)) {
                \Storage::disk('public')->delete($book->foto);
            }
            $data['foto'] = $request->file('foto')->store('books', 'public');
        }

        $book->update($data);

        ActivityHelper::log('UPDATE_BUKU', "Update buku: {$book->judul}");

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diupdate.');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $judul = $book->judul;
        $book->delete();
        
        ActivityHelper::log('DELETE_BUKU', "Hapus buku: {$judul}");

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }
}
