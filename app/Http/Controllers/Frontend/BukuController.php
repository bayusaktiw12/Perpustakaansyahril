<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index()
{
    $buku = Buku::all();
    return view('page.frontend.buku.index', compact('buku'));
}

    public function create()
{
    return view('page.frontend.buku.create');
}

    public function store(Request $request)
{
    $data = $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'kategori' => 'required',
        'tahun' => 'required|numeric',
        'stok' => 'required|numeric',
        'cover' => 'image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('cover', 'public');
    }

    Buku::create($data);

    return redirect('/buku')->with('success', 'Buku berhasil ditambahkan!');
}

    public function edit($id)
{
    $buku = Buku::findOrFail($id);
    return view('page.frontend.buku.edit', compact('buku'));
}

    public function show($id)
{
    $buku = Buku::findOrFail($id);
    return view('page.frontend.buku.show', compact('buku'));
}

    public function update(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $data = $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'kategori' => 'required',
        'tahun' => 'required|numeric',
        'stok' => 'required|numeric',
        'cover' => 'image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('cover', 'public');
    }

    $buku->update($data);

    return redirect('/buku')->with('success', 'Buku berhasil diupdate!');
}

    public function destroy($id)
{
    Buku::destroy($id);
    return redirect()->back()->with('success', 'Buku berhasil dihapus!');
}
}
