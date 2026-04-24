<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_peminjam',
        'user_id',
        'book_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali_target',
        'tanggal_kembali',
        'catatan',
        'status',
        'status_buku',
        'denda',
        'alasan_denda'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
