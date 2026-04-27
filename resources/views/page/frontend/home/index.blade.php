@extends('layout.frontend.app')
@section('content')

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
}

/* ===== LAYOUT ===== */
.wrapper {
    display: flex;
    width: 100%;
    min-height: 100vh;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 240px;
    background: #2f3542;
    color: white;
    padding: 20px;
}

.logo {
    background: #1e90ff;
    padding: 12px;
    text-align: center;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: bold;
}

.sidebar ul {
    list-style: none;
}

.sidebar ul li {
    margin: 10px 0;
}

.sidebar ul li a {
    display: block;
    padding: 12px;
    color: #dcdde1;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #1e90ff;
    color: white;
}

/* ===== CONTENT ===== */
.content {
    flex: 1;
    padding: 30px;
    background: #f1f2f6;
    width: 100%;
}

/* ===== TOPBAR ===== */
.topbar {
    margin-bottom: 20px;
}

.topbar h2 {
    margin-bottom: 5px;
}

/* ===== CARDS ===== */
.cards {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
}

.card-box {
    flex: 1;
    padding: 25px;
    border-radius: 12px;
    color: white;
    text-align: center;
}

.card-box h3 {
    font-size: 28px;
    margin-top: 10px;
}

.blue { background: #1e90ff; }
.green { background: #2ecc71; }
.orange { background: #f39c12; }

/* ===== TABLE ===== */
.table-container {
    background: white;
    padding: 25px;
    border-radius: 12px;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}

.custom-table th,
.custom-table td {
    padding: 14px;
}

.custom-table th {
    background: #f1f2f6;
}

.custom-table td {
    border-top: 1px solid #ddd;
}

/* ===== BADGE ===== */
.badge {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
}

.badge-warning { background: orange; }
.badge-danger { background: red; color: white; }
.badge-primary { background: blue; color: white; }

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .cards {
        flex-direction: column;
    }

    .sidebar {
        display: none;
    }
}
</style>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">PERPUSTAKAANKU</div>

        <ul>
            <li>
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                   Home
                </a>
            </li>

            <li>
                <a href="{{ url('/buku') }}"
                   class="{{ request()->is('buku*') ? 'active' : '' }}">
                   Buku
                </a>
            </li>

            <li>
                <a href="{{ url('/peminjaman') }}"
                   class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
                   Peminjaman
                </a>
            </li>

            <li>
                <a href="{{ url('/pengembalian') }}"
                   class="{{ request()->is('pengembalian*') ? 'active' : '' }}">
                   Pengembalian
                </a>
            </li>

            <li>
                <a href="{{ url('/denda') }}"
                   class="{{ request()->is('denda*') ? 'active' : '' }}">
                   Denda
                </a>
            </li>

            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOP -->
        <div class="topbar">
            <h2>Dashboard</h2>
            <p>Selamat datang <b>{{ Auth::user()->name ?? 'User' }}</b></p>
        </div>

        <!-- CARDS -->
        <div class="cards">
            <div class="card-box blue">
                <p>Total Peminjaman</p>
                <h3>5</h3>
            </div>

            <div class="card-box green">
                <p>Total Buku</p>
                <h3>32</h3>
            </div>

            <div class="card-box orange">
                <p>Total Dikembalikan</p>
                <h3>0</h3>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-container">

            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Bayu Sakti Darmawan</td>
                        <td>Kamus Bahasa Jepang</td>
                        <td>22-04-2026</td>
                        <td>22-04-2026</td>
                        <td><span class="badge badge-warning">Pending</span></td>
                    </tr>

                    <tr>
                        <td>Andika Setiadi</td>
                        <td>Kamus Bahasa Inggris</td>
                        <td>22-04-2026</td>
                        <td>22-04-2026</td>
                        <td><span class="badge badge-danger">Ditolak</span></td>
                    </tr>
                    <tr>
                        <td>Rifki Maolana Malik</td>
                        <td>Kamus Bahasa Jawa</td>
                        <td>22-04-2026</td>
                        <td>22-04-2026</td>
                        <td><span class="badge badge-primary">Dipinjam</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection