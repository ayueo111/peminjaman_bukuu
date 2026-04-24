<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'tahun',
        'stok',
        'harga',
        'category_id',
        'foto'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($book) {
            if (empty($book->kode_buku)) {
                $lastBook = static::orderBy('id', 'desc')->first();
                $nextId = $lastBook ? $lastBook->id + 1 : 1;
                $book->kode_buku = 'BK-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
