<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // Tampilkan semua peminjaman
    public function index()
    {
        $loans = Loan::with('book')->get();
        return view('loans.index', compact('loans'));
    }

    // Form peminjaman
    public function create()
    {
        $books = Book::all();
        return view('loans.create', compact('books'));
    }

    // USER mengajukan peminjaman (status = pending)
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date'
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($request->jumlah > $book->stok) {
            return back()->with('error', 'Stok tidak cukup');
        }

        // Cek apakah ada pinjaman yang terlambat (hanya untuk siswa)
        if (auth()->user()->role === 'siswa') {
            $overdueLoans = Loan::where('user_id', auth()->id())
                ->where('status', 'approved')
                ->whereNotNull('tanggal_kembali_target')
                ->where('tanggal_kembali_target', '<', now())
                ->exists();

            if ($overdueLoans) {
                return back()->with('error', 'Anda memiliki buku yang terlambat dikembalikan. Silakan kembalikan buku tersebut sebelum meminjam buku baru.');
            }
        }

        // Jangan set deadline di sini, petugas yang akan set saat approve
        Loan::create([
            'nama_peminjam' => auth()->user()->name,
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali_target' => null,  // Akan diset saat petugas approve
            'catatan' => $request->catatan ?? null,
            'status' => 'pending'
        ]);
        
        // Catat aktivitas
        ActivityHelper::log('CREATE_PEMINJAMAN', "Ajukan peminjaman buku: {$book->judul}");

        $redirectRoute = auth()->user()->role === 'siswa' ? 'siswa.loans.index' : 'loans.index';

        return redirect()->route($redirectRoute)->with('success', 'Peminjaman berhasil diajukan, menunggu persetujuan');
    }

    // PETUGAS menyetujui peminjaman + set deadline
    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'durasi_hari' => 'required|integer|min:1|max:90'
        ]);

        $loan = Loan::findOrFail($id);
        $book = $loan->book;

        if ($loan->status != 'pending') {
            return back();
        }

        if (!$book) {
            return back()->with('error', 'Data buku tidak ditemukan atau sudah dihapus');
        }

        if ($loan->jumlah > $book->stok) {
            return back()->with('error', 'Stok tidak cukup');
        }

        // Set deadline berdasarkan input durasi
        $tanggal_pinjam = \Carbon\Carbon::parse($loan->tanggal_pinjam);
        $tanggal_kembali_target = $tanggal_pinjam->copy()->addDays($validated['durasi_hari']);

        $loan->status = 'approved';
        $loan->tanggal_kembali_target = $tanggal_kembali_target;
        $loan->save();

        $book->stok -= $loan->jumlah;
        $book->save();

        ActivityHelper::log('APPROVE_PEMINJAMAN', "Setujui peminjaman {$book->judul} sampai " . $tanggal_kembali_target->format('d M Y'));

        return back()->with('success', 'Peminjaman disetujui sampai ' . $tanggal_kembali_target->format('d M Y'));
    }

    // ADMIN menolak peminjaman
    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->status = 'rejected';
        $loan->save();

        return back()->with('success', 'Peminjaman ditolak');
    }

    // ADMIN memproses pengembalian
    public function return($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status != 'approved') {
            return back()->with('error', 'Belum disetujui atau sudah dikembalikan');
        }

        $book = $loan->book;
        if ($book) {
            $book->stok += $loan->jumlah;
            $book->save();
        }

        $loan->status = 'selesai';
        $loan->tanggal_kembali = now();
        $loan->save();

        return back()->with('success', 'Buku berhasil dikembalikan');
    }

    // Halaman pengembalian
    public function returns()
    {
        $loans = Loan::with('book')->whereNull('tanggal_kembali')->get();
        return view('returns.index', compact('loans'));
    }

    // Proses pengembalian dari halaman returns
    public function processReturn(Request $request, Loan $loan)
    {
        try {
            if (!in_array($loan->status, ['approved', 'waiting_return'])) {
                return back()->with('error', 'Peminjaman ini tidak bisa dikembalikan');
            }

            $request->validate([
                'status_buku' => 'required|in:baik,hilang',
                'denda' => 'nullable|numeric|min:0',
                'alasan_denda' => 'nullable|string'
            ]);

            $book = $loan->book;
            // Jika kondisi BAIK, stok dikembalikan
            if ($request->status_buku == 'baik' && $book) {
                $book->stok += $loan->jumlah;
                $book->save();
            }
            // Jika HILANG, stok TIDAK dikembalikan (karena buku fisik hilang)

            $loan->status = 'selesai';
            $loan->status_buku = $request->status_buku;
            $loan->denda = $request->denda ?? 0;
            $loan->alasan_denda = $request->alasan_denda;
            $loan->tanggal_kembali = now();
            $loan->save();

            $msg = 'Buku berhasil diterima kembali.';
            if ($request->status_buku == 'hilang') {
                $msg .= ' Status: HILANG. Denda: Rp ' . number_format($loan->denda, 0, ',', '.');
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            \Log::error('Gagal terima kembali: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Update alasan kerusakan/hilang dari siswa
    public function updateAlasan(\Illuminate\Http\Request $request, Loan $loan)
    {
        // Validasi: hanya siswa yang meminjam atau admin yang bisa update
        if (auth()->id() !== $loan->user_id && auth()->user()->role !== 'admin') {
            return back()->with('error', 'Tidak authorized');
        }

        $request->validate([
            'alasan_siswa' => 'required|string|min:10|max:500'
        ]);

        $loan->update([
            'alasan_siswa' => $request->alasan_siswa
        ]);

        return back()->with('success', 'Laporan kerusakan/hilang berhasil disimpan');
    }

    // SISWA mengajukan pengembalian (status = waiting_return)
    public function requestReturn(Loan $loan)
    {
        // Validasi: hanya siswa yang meminjam yang bisa request
        if (auth()->id() !== $loan->user_id) {
            return back()->with('error', 'Tidak authorized');
        }

        if ($loan->status !== 'approved') {
            return back()->with('error', 'Peminjaman ini tidak bisa dikembalikan');
        }

        $loan->update([
            'status' => 'waiting_return'
        ]);

        ActivityHelper::log('RETURN_REQUEST', "Ajukan pengembalian buku: {$loan->book->judul}");

        return back()->with('success', 'Permintaan pengembalian berhasil diajukan, menunggu verifikasi admin');
    }
}
