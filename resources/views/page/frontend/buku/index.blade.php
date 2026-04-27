@extends('layout.frontend.app')
@section('content')

<style>
body {
    background:#f1f5f9;
    font-family:Arial;
    margin:0;
}

/* WRAPPER */
.wrapper {
    display:flex;
}

/* SIDEBAR */
.sidebar {
    width:250px;
    height:100vh;
    background:#2f3542;
    color:white;
    position:fixed;
}

.sidebar h4 {
    text-align:center;
    padding:20px;
    background:#1e272e;
    margin:0;
}

.sidebar a {
    display:block;
    padding:12px 20px;
    color:#dcdde1;
    text-decoration:none;
}

.sidebar a:hover {
    background:#57606f;
}

.sidebar .active {
    background:#1e90ff;
    color:white;
}

/* CONTENT */
.main-content {
    margin-left:250px;
    width:100%;
}

.container {
    padding:30px;
    display:flex;
    justify-content:flex-start;
}

/* CARD */
.card-custom {
    background:#fff;
    border-radius:12px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    width:100%;
    max-width:1000px;
}

/* HEADER */
.header-flex {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header-flex h3 {
    margin:0;
}

/* BUTTON GROUP */
.top-action {
    display:flex;
    gap:10px;
}

/* TABLE */
.table-custom {
    width:100%;
    border-collapse:collapse;
}

.table-custom thead {
    background:#f3f4f6;
}

.table-custom th {
    padding:12px;
    font-weight:600;
    color:#374151;
    text-align:left;
}

.table-custom td {
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    color:#4b5563;
    text-align:left;
}

.table-custom tbody tr:hover {
    background:#f9fafb;
}

/* KHUSUS */
.text-center {
    text-align:center !important;
}

/* BUTTON */
.btn {
    padding:7px 14px;
    border-radius:6px;
    font-size:13px;
    border:none;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
}

.btn-primary { background:#2563eb; color:#fff; }
.btn-primary:hover { background:#1d4ed8; }

.btn-warning { background:#f59e0b; color:#000; }
.btn-danger { background:#dc2626; color:#fff; }
.btn-light { background:#e5e7eb; }

/* AKSI */
.aksi-group {
    display:flex;
    gap:5px;
    justify-content:center;
}

/* ALERT */
.alert-success {
    background:#bbf7d0;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
}
</style>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4>PERPUSTAKAANKU</h4>

        <a href="/">Dashboard</a>
        <a href="/buku" class="active">Buku</a>
        <a href="/peminjaman">Peminjaman</a>
        <a href="/pengembalian">Pengembalian</a>
        <a href="/denda">Denda</a>
        <a href="/logout">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="main-content">
        <div class="container">

            <div class="card-custom">

                <!-- HEADER -->
                <div class="header-flex">
                    <h3>Data Buku</h3>

                    <div class="top-action">
                        <a href="/" class="btn btn-light">← Kembali</a>
                        <a href="/buku/create" class="btn btn-primary">+ Tambah Buku</a>
                    </div>
                </div>

                <!-- ALERT -->
                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- TABLE -->
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width:50px;">No</th>
                            <th style="width:80px;">Cover</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($buku as $i => $b)
                        <tr>
                            <td class="text-center">{{ $i+1 }}</td>

                            <td class="text-center">
                                @if($b->cover)
                                    <img src="{{ asset('storage/'.$b->cover) }}" width="60" style="border-radius:6px;">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $b->judul }}</td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->penerbit }}</td>
                            <td class="text-center">{{ $b->kategori }}</td>
                            <td class="text-center">{{ $b->tahun }}</td>
                            <td class="text-center">{{ $b->stok }}</td>

                            <td>
                                <div class="aksi-group">
                                    <a href="{{ route('buku.show', $b->id) }}" class="btn btn-primary">Detail</a>
                                    <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-warning">Edit</a>

                                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" onclick="return confirm('Hapus buku ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                        <td colspan="9" class="text-center" style="padding:20px; color:#6b7280;">
                            Belum ada data buku
                        </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

            </div>

        </div>
    </div>

</div>

@endsection