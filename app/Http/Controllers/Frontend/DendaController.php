<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    public function index()
    {
        $denda = Denda::with('peminjaman.buku')->get();
        return view('page.frontend.denda.index', compact('denda'));
    }

    public function destroy($id)
    {
        $denda = Denda::findOrFail($id);
        $denda->delete();

        return redirect()->route('denda.index')
            ->with('success', 'Data denda berhasil dihapus');
    }

    public function bayar($id)
    {
        $denda = Denda::findOrFail($id);
        $denda->status = 'lunas';
        $denda->save();

        return redirect()->route('denda.index')
            ->with('success', 'Denda sudah dibayar');
    }
}