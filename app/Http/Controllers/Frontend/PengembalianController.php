<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // INDEX
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman.buku')->get();
        return view('page.frontend.pengembalian.index', compact('pengembalian'));
    }

    // CREATE
    public function create()
    {
        $peminjaman = Peminjaman::with('buku')->get();
        return view('page.frontend.pengembalian.create', compact('peminjaman'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required',
            'tgl_kembali' => 'required|date'
        ]);

        Pengembalian::create([
            'peminjaman_id' => $request->peminjaman_id,
            'tgl_kembali' => $request->tgl_kembali
        ]);

        return redirect()->route('pengembalian.index')
                         ->with('success', 'Data pengembalian berhasil ditambahkan');
    }

    // DELETE
    public function destroy($id)
    {
        $data = Pengembalian::findOrFail($id);
        $data->delete();

        return redirect()->route('pengembalian.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}