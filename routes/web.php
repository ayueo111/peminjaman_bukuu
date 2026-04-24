<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\DendaPaymentController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

// DEBUG ROUTE
Route::get('/debug-user', function () {
    if (!auth()->check()) {
        return "Not logged in";
    }
    $user = auth()->user();
    return "User: {$user->name}, Email: {$user->email}, Role: " . ($user->role ?? 'NULL');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT SESUAI ROLE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($user->role === 'siswa') {
        return redirect('/siswa/dashboard');
    }


    abort(403);
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        $books = \App\Models\Book::with('category')->get();
        return view('admin.dashboard', compact('books'));
    })->name('admin.dashboard');

    // DATA BUKU
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // PEMINJAMAN
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::post('/admin/loans/return/{loan}', [LoanController::class, 'return'])->name('loans.return');

    // PENGEMBALIAN
    Route::get('/returns', [LoanController::class, 'returns'])->name('returns.index');
    Route::post('/admin/returns/process/{loan}', [LoanController::class, 'processReturn'])->name('returns.process');

    // KATEGORI
    Route::resource('categories', CategoryController::class);

    // MANAJEMEN USER
    Route::resource('users', UserController::class);

    // LOG AKTIVITAS
    Route::get('/activity-logs', function () {
        $logs = \App\Models\ActivityLog::orderBy('created_at', 'desc')->paginate(20);
        return view('activity-logs.index', compact('logs'));
    })->name('activity-logs.index');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', function () {
        $books = \App\Models\Book::with('category')->get();
        $totalBukuTersedia = \App\Models\Book::sum('stok');
        return view('siswa.dashboard', compact('books', 'totalBukuTersedia'));
    })->name('siswa.dashboard');

    // SISWA - DAFTAR BUKU
    Route::get('/siswa/books', function () {
        $books = \App\Models\Book::with('category')->get();
        return view('siswa.books', compact('books'));
    })->name('siswa.books');

    // SISWA - PEMINJAMAN
    Route::get('/siswa/loans/create', function () {
        $books = \App\Models\Book::where('stok', '>', 0)->get();
        return view('siswa.create-loan', compact('books'));
    })->name('siswa.loans.create');
    Route::post('/siswa/loans', [LoanController::class, 'store'])->name('siswa.loans.store');
    Route::post('/siswa/loans/{loan}/return-request', [LoanController::class, 'requestReturn'])->name('siswa.loans.return-request');
    Route::patch('/siswa/loans/{loan}/alasan', [LoanController::class, 'updateAlasan'])->name('siswa.loans.alasan');
    Route::get('/siswa/loans', function () {
        $loans = \App\Models\Loan::where('user_id', auth()->id())->get();
        return view('siswa.loans', compact('loans'));
    })->name('siswa.loans.index');

    // SISWA - RIWAYAT PEMINJAMAN
    Route::get('/siswa/riwayat-peminjaman', function () {
        $historyLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->whereIn('status', ['returned', 'selesai'])
            ->with('book')
            ->orderBy('tanggal_kembali', 'desc')
            ->paginate(20);

        $totalDendaBayar = \App\Models\Loan::where('user_id', auth()->id())
            ->whereIn('status', ['returned', 'selesai'])
            ->where('denda_status', 'lunas')
            ->sum('denda');

        return view('siswa.riwayat-peminjaman', compact('historyLoans', 'totalDendaBayar'));
    })->name('siswa.riwayat-peminjaman');

});

/*
|--------------------------------------------------------------------------
| MERGED PETUGAS -> ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $books = \App\Models\Book::with('category')->get();
        return view('admin.dashboard', compact('books'));
    })->name('admin.dashboard');

    // DAFTAR BUKU
    Route::get('/admin/books', [AdminTransactionController::class, 'booksIndex'])->name('admin.books');

    // SETUJUI PEMINJAMAN
    Route::get('/admin/approve-loans', [AdminTransactionController::class, 'approveLoanIndex'])->name('admin.approve-loans');
    Route::put('/admin/loans/{loan}/approve', [AdminTransactionController::class, 'approveLoan'])->name('admin.approve-loan');
    Route::delete('/admin/loans/{loan}/reject', [AdminTransactionController::class, 'rejectLoan'])->name('admin.reject-loan');

    // VALIDASI PENGEMBALIAN
    Route::get('/admin/validate-returns', [AdminTransactionController::class, 'validateReturnIndex'])->name('admin.validate-returns');
    Route::post('/admin/loans/{loan}/validate-return', [AdminTransactionController::class, 'validateReturn'])->name('admin.validate-return');

    // LAPORAN
    Route::get('/admin/reports', [AdminTransactionController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/laporan-peminjaman', [AdminTransactionController::class, 'laporanPeminjaman'])->name('admin.laporan-peminjaman');

    // CETAK STRUK PEMINJAMAN & PENGEMBALIAN
    Route::get('/admin/loans/{loan}/cetak-peminjaman', [AdminTransactionController::class, 'cetakStrukPeminjaman'])->name('admin.cetak-peminjaman');
    Route::get('/admin/loans/{loan}/cetak-pengembalian', [AdminTransactionController::class, 'cetakStrukPengembalian'])->name('admin.cetak-pengembalian');


});

require __DIR__ . '/auth.php';
