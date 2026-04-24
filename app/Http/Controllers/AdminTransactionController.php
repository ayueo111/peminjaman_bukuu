<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Helpers\DendaHelper;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use Mail;
use App\Mail\KirimStruk;
use PDF;

class AdminTransactionController extends Controller
{
    // ================= BOOKS =================
    public function booksIndex()
    {
        $books = Book::with(['loans' => function ($query) {
            $query->whereIn('status', ['tersedia', 'tidak tersedia']);
        }])->get();

        foreach ($books as $book) {
            $jumlahDipinjam = $book->loans->sum('jumlah');

            $book->buku_dipinjam = $jumlahDipinjam;
            $book->stok_tersedia = $book->stok - $jumlahDipinjam;
        }

        $totalStok = $books->sum('stok'); // total semua stok
        $totalStokTersedia = $books->sum('stok_tersedia'); // total stok tersedia

        return view('admin.books', compact(
            'books',
            'totalStok',
            'totalStokTersedia'
        ));
    }

    // ================= APPROVE =================
    public function approveLoanIndex()
    {
        $loans = Loan::with(['user', 'book'])
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.approve-loans', compact('loans'));
    }

    public function approveLoan(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'durasi_hari' => 'required|integer|min:1|max:90'
        ]);

        $durasi = (int) $validated['durasi_hari'];

        $tanggal_pinjam = \Carbon\Carbon::parse($loan->tanggal_pinjam);
        $tanggal_kembali_target = $tanggal_pinjam->copy()->addDays($durasi);

        $loan->update([
            'status' => 'approved',
            'tanggal_kembali_target' => $tanggal_kembali_target
        ]);

        $loan->book->stok -= $loan->jumlah;
        $loan->book->save();

        return redirect()->route('admin.approve-loans')
            ->with('success', 'Peminjaman disetujui');
    }

    public function rejectLoan(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('admin.approve-loans')->with('success', 'Peminjaman ditolak');
    }

    // ================= VALIDASI =================
    public function validateReturnIndex()
    {
        $loans = Loan::whereIn('status', ['approved', 'waiting_return'])
            ->with(['user', 'book'])
            ->get();

        return view('admin.validate-returns', compact('loans'));
    }

    public function validateReturn(Request $request, Loan $loan)
    {
        $request->validate([
            'jumlah_kembali_baik' => 'required|integer|min:0',
            'jumlah_kembali_rusak' => 'required|integer|min:0',
            'jumlah_kembali_hilang' => 'required|integer|min:0',
        ]);

        $baik = (int) $request->jumlah_kembali_baik;
        $rusak = (int) $request->jumlah_kembali_rusak;
        $hilang = (int) $request->jumlah_kembali_hilang;

        $total = $baik + $rusak + $hilang;

        if ($total != $loan->jumlah) {
            return back()->with('error', 'Jumlah tidak sesuai!');
        }

        $loan->update([
            'tanggal_kembali' => now(),
            'jumlah_kembali_baik' => $baik,
            'jumlah_kembali_rusak' => $rusak,
            'jumlah_kembali_hilang' => $hilang,
            'denda' => $request->denda ?? 0,
            'status' => 'returned'
        ]);

        // stok balik
        if ($baik > 0) {
            $loan->book->stok += $baik;
            $loan->book->save();
        }

        // 🔥 EMAIL + PDF
        try {
            $pdf = PDF::loadView('pdf.struk-pengembalian', [
                'loan' => $loan,
                'tanggal_cetak' => now()
            ])->output();

            Mail::to($loan->user->email)->send(new KirimStruk($pdf));
        } catch (\Exception $e) {
            \Log::error('Email gagal: ' . $e->getMessage());
        }

        return redirect()->route('admin.validate-returns')
            ->with('success', 'Validasi berhasil & email terkirim');
    }


    // ================= STRUK =================
    public function cetakStrukPengembalian(Loan $loan)
    {
        $pdf = \PDF::loadView('pdf.struk-pengembalian', [
            'loan' => $loan,
            'tanggal_cetak' => now()
        ]);

        return $pdf->download('struk-'.$loan->id.'.pdf');
    }

    public function cetakStrukPeminjaman(Loan $loan)
    {
        $pdf = \PDF::loadView('pdf.struk-peminjaman', [
            'loan' => $loan,
            'tanggal_cetak' => now()
        ]);

        return $pdf->download('struk-'.$loan->id.'.pdf');
    }

    // ================= REPORT =================
    public function reports(Request $request)
    {
        $filter = $request->get('filter', 'all');

        if ($filter === 'pending') {
            $loans = Loan::where('status', 'pending')->with(['user', 'book'])->get();
        } elseif ($filter === 'approved') {
            $loans = Loan::where('status', 'approved')->with(['user', 'book'])->get();
        } elseif ($filter === 'rejected') {
            $loans = Loan::where('status', 'rejected')->with(['user', 'book'])->get();
        } else {
            $loans = Loan::with(['user', 'book'])->get();
        }

        return view('admin.reports', compact('loans'));
    }

    // ================= LAPORAN PEMINJAMAN =================
    public function laporanPeminjaman(Request $request)
    {
        $query = Loan::whereIn('status', ['returned', 'selesai'])
            ->with(['user', 'book']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        $loans = $query->orderBy('tanggal_kembali', 'desc')->paginate(10);

        $users = \App\Models\User::where('role', 'siswa')->get();
        $books = Book::all();

        return view('admin.laporan-peminjaman', compact('loans', 'users', 'books'));
    }
}