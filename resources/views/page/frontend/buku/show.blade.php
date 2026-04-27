@extends('layout.frontend.app')
@section('content')

<style>
body {
    background-color: #f1f5f9;
    font-family: Arial, sans-serif;
}

/* CONTAINER */
.container-detail {
    padding: 40px;
    display: flex;
    justify-content: center;
}

/* CARD */
.card-detail {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    max-width: 900px;
    width: 100%;
    display: flex;
    gap: 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* GAMBAR */
.book-image img {
    width: 260px;
    height: auto;
    border-radius: 12px;
    object-fit: cover;
}

/* DETAIL */
.book-info {
    flex: 1;
    color: #1e293b;
}

.book-info h2 {
    margin-bottom: 20px;
    font-weight: bold;
}

/* LIST */
.detail-item {
    margin-bottom: 10px;
    font-size: 16px;
}

.detail-item span {
    font-weight: 600;
    display: inline-block;
    width: 100px;
}

/* BUTTON */
.button-group {
    margin-top: 25px;
}

.btn {
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    margin-right: 10px;
    transition: 0.3s;
}

/* KEMBALI */
.btn-back {
    background-color: #2563eb;
    color: #fff;
}

.btn-back:hover {
    background-color: #1d4ed8;
}

/* EDIT */
.btn-edit {
    background-color: #16a34a;
    color: #fff;
}

.btn-edit:hover {
    background-color: #15803d;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .card-detail {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .detail-item span {
        width: auto;
        display: block;
    }
}
</style>

<div class="container-detail">
    <div class="card-detail">

        <!-- DETAIL -->
        <div class="book-info">
            <h2>{{ $buku->judul }}</h2>

            <div class="detail-item">
                <span>Penulis:</span> {{ $buku->penulis }}
            </div>

            <div class="detail-item">
                <span>Penerbit:</span> {{ $buku->penerbit }}
            </div>

            <div class="detail-item">
                <span>Kategori:</span> {{ $buku->kategori }}
            </div>

            <div class="detail-item">
                <span>Tahun:</span> {{ $buku->tahun }}
            </div>

            <div class="detail-item">
                <span>Stok:</span> {{ $buku->stok }}
            </div>

            <!-- BUTTON -->
            <div class="button-group">
                <a href="{{ route('buku.index') }}" class="btn btn-back">← Kembali</a>
            </div>
        </div>

    </div>
</div>
@endsection