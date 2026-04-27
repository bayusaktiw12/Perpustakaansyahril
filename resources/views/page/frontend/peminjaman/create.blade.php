@extends('layout.frontend.app')

@section('content')
<style>
    body {
        background-color: #eef1f5;
    }

    .center-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card-form {
        width: 450px;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-form h3 {
        margin-bottom: 20px;
        font-weight: bold;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 15px;
    }

    .btn-primary {
        background: #3b82f6;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        color: white;
    }

    .btn-secondary {
        background: #e5e7eb;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
    }

    .btn-group {
        margin-top: 10px;
    }
</style>

<div class="center-wrapper">

    <div class="card-form">
        <h3>Tambah Peminjaman</h3>

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <input type="text" name="nama" class="form-control" placeholder="Nama Peminjam" required>

            <select name="buku_id" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}">{{ $b->judul }}</option>
                @endforeach
            </select>

            <input type="date" name="tgl_pinjam" class="form-control" required>

            <input type="date" name="tgl_kembali" class="form-control" required>

            <div class="btn-group">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('peminjaman.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>

    </div>

</div>
@endsection