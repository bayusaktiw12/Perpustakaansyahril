<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
{
    $peminjaman = Peminjaman::with('buku')->get();
    return view('page.frontend.peminjaman.index', compact('peminjaman'));
}

    public function create()
{
    $buku = Buku::all();
    return view('page.frontend.peminjaman.create', compact('buku'));
}

    public function store(Request $request)
{
    Peminjaman::create([
        'nama' => $request->nama,
        'buku_id' => $request->buku_id,
        'tgl_pinjam' => $request->tgl_pinjam,
        'tgl_kembali' => $request->tgl_kembali,
        'status' => 'dipinjam'
    ]);

    return redirect()->route('peminjaman.index')->with('success', 'Data berhasil ditambahkan');
}
}
