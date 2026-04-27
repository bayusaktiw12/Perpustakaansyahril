<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'nama',
        'buku_id',
        'tgl_pinjam',
        'tgl_kembali',
        'status'
    ];

    // RELASI KE BUKU
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}