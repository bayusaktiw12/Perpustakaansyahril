@extends('layout.frontend.app')
@section('content')

<style>
body {
    background-color: #f1f5f9;
    font-family: Arial, sans-serif;
}

.container {
    padding: 30px;
}

/* CARD */
.card-custom {
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: auto;
}

/* HEADER */
.card-custom h3 {
    margin-bottom: 20px;
    color: #111827;
}

/* INPUT */
.input {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    outline: none;
}

.input:focus {
    border-color: #2563eb;
}

/* BUTTON */
.btn {
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}

.btn-warning {
    background: #f59e0b;
    color: white;
    border: none;
}

.btn-warning:hover {
    background: #d97706;
}

.btn-secondary {
    background: #e5e7eb;
    color: black;
}
</style>

<div class="container">

    <div class="card-custom">

        <h3>Edit Buku</h3>

        <form action="/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="text" name="judul" value="{{ $buku->judul }}" class="input">
            <input type="text" name="penulis" value="{{ $buku->penulis }}" class="input">
            <input type="text" name="penerbit" value="{{ $buku->penerbit }}" class="input">

            <select name="kategori" class="input">
                <option value="">-- Pilih Kategori --</option>
                <option {{ $buku->kategori == 'Novel' ? 'selected' : '' }}>Novel</option>
                <option {{ $buku->kategori == 'Pelajaran' ? 'selected' : '' }}>Pelajaran</option>
                <option {{ $buku->kategori == 'Cerpen' ? 'selected' : '' }}>Cerpen</option>
            </select>

            <input type="number" name="tahun" value="{{ $buku->tahun }}" class="input">
            <input type="number" name="stok" value="{{ $buku->stok }}" class="input">

            <input type="file" name="cover" class="input">

            <div style="margin-top:15px;">
                <button class="btn btn-warning">Update</button>
                <a href="/buku" class="btn btn-secondary">Kembali</a>
            </div>

        </form>

    </div>

</div>

@endsection