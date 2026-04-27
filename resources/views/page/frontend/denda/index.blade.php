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

.sidebar a:hover { background:#57606f; }
.sidebar .active { background:#1e90ff; color:white; }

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

/* BUTTON */
.top-action {
    display:flex;
    gap:10px;
}

.btn {
    padding:7px 14px;
    border-radius:6px;
    font-size:13px;
    border:none;
    cursor:pointer;
    text-decoration:none;
}

.btn-primary { background:#2563eb; color:#fff; }
.btn-light { background:#e5e7eb; }
.btn-danger { background:#dc2626; color:#fff; }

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
    text-align:left;
    font-weight:600;
    color:#374151;
}

.table-custom td {
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    text-align:left;
    color:#4b5563;
}

.table-custom tbody tr:hover {
    background:#f9fafb;
}

/* CENTER */
.text-center {
    text-align:center;
}

/* BADGE */
.badge {
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.badge-success {
    background:#22c55e;
    color:white;
}

.badge-danger {
    background:#ef4444;
    color:white;
}

/* AKSI */
.aksi-group {
    display:flex;
    gap:5px;
    justify-content:center;
}

/* EMPTY */
.empty-state {
    text-align:center;
    padding:40px;
    color:#9ca3af;
}
</style>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4>PERPUSTAKAANKU</h4>

        <a href="/">Dashboard</a>
        <a href="/buku">Buku</a>
        <a href="/peminjaman">Peminjaman</a>
        <a href="/pengembalian">Pengembalian</a>
        <a href="/denda" class="active">Denda</a>
        <a href="/logout">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="main-content">
        <div class="container">

            <div class="card-custom">

                <!-- HEADER -->
                <div class="header-flex">
                    <h3>Data Denda</h3>

                    <div class="top-action">
                        <a href="{{ route('denda.index') }}" class="btn btn-light">← Kembali</a>
                    </div>
                </div>

                <!-- TABLE -->
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width:50px;">No</th>
                            <th>Nama</th>
                            <th>Buku</th>
                            <th class="text-center">Terlambat Hari</th>
                            <th class="text-center">Jumlah Denda</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($denda as $key => $d)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $d->peminjaman->nama }}</td>
                            <td>{{ $d->peminjaman->buku->judul }}</td>
                            <td class="text-center">{{ $d->hari_terlambat }}</td>
                            <td class="text-center">
                                Rp {{ number_format($d->jumlah_denda, 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                @if($d->status == 'lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @else
                                    <span class="badge badge-danger">Belum Lunas</span>
                                @endif
                            </td>

                            <td>
                                <div class="aksi-group">
                                    <form action="#" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger"
                                            onclick="return confirm('Hapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                     Belum ada data denda
                                </div>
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