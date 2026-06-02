@extends('layouts.sidebar')

@section('content')

<div class="dashboard-header">
    <h1>Dashboard</h1>
</div>

{{-- STATS --}}
<div class="stats-container">

    {{-- TOTAL PENDAPATAN --}}
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <div class="stat-info">
            <h3>Total Pendapatan</h3>
            <h1>Rp. {{ number_format($totalPendapatan, 0, ',', '.') }}</h1>
        </div>
    </div>

    {{-- TOTAL TRANSAKSI --}}
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <div class="stat-info">
            <h3>Total Transaksi</h3>
            <h1>{{ $totalTransaksi }}</h1>
        </div>
    </div>

    {{-- TOTAL OBAT --}}
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-pills"></i>
        </div>
        <div class="stat-info">
            <h3>Total Obat</h3>
            <h1>{{ $totalObat }}</h1>
        </div>
    </div>

    {{-- TOTAL PELANGGAN --}}
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-info">
            <h3>Total Pelanggan</h3>
            <h1>{{ $totalPelanggan }}</h1>
        </div>
    </div>
</div>

{{-- DASHBOARD BOTTOM --}}
<div class="dashboard-bottom">
    {{-- STOK MENIPIS --}}
    <div class="dashboard-box">
        <div class="dashboard-box-header">
            <h2>
                <i class="fa-solid fa-triangle-exclamation"></i>
                Obat Hampir Habis
            </h2>
        </div>
        <div class="dashboard-list">
            @forelse ($stokMenipis as $obat)
            <div class="dashboard-item">
                <span>
                    {{ $obat->nama_obat }}
                </span>
                <span class="danger-badge">
                    {{ $obat->stok->sum('jumlah_stok') }}
                    Tersisa
                </span>
            </div>
            @empty
            <div class="dashboard-item">
                <span>
                    Tidak ada stok menipis.
                </span>
            </div>
            @endforelse
        </div>
    </div>

    {{-- KADALUARSA --}}
    <div class="dashboard-box">
        <div class="dashboard-box-header">
            <h2>
                <i class="fa-solid fa-clock"></i>
                Kadaluarsa Terdekat
            </h2>
        </div>
        <div class="dashboard-list">
            @forelse ($kadaluwarsa as $stok)
            <div class="dashboard-item">
                <span>
                    {{ $stok->obat->nama_obat }}
                </span>
                <span class="warning-badge">
                    {{ \Carbon\Carbon::parse($stok->tanggal_kadaluarsa)->format('d M Y') }}
                </span>
            </div>
            @empty
            <div class="dashboard-item">
                <span>
                    Tidak ada obat mendekati kadaluarsa.
                </span>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection