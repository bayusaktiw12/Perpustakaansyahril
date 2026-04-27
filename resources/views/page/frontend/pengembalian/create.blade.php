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
</style>

<div class="center-wrapper">

    <div class="card-form">
        <h3>Tambah Pengembalian</h3>

        <form action="{{ route('pengembalian.store') }}" method="POST">
            @csrf

            <select name="peminjaman_id" class="form-control" required>
                <option value="">-- Pilih Peminjaman --</option>
                @foreach($peminjaman as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama }} - {{ $p->buku->judul }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="tgl_kembali" class="form-control" required>

            <div>
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('pengembalian.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>

    </div>

</div>
@endsection