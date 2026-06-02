@extends('layouts.sidebar')

@section('content')

<div class="obat-header">

    <h1>Data Obat</h1>

    <form action="{{ url('/obat') }}" method="GET">

        <div class="top-table">
            <button type="submit" hidden></button>

            {{-- SEARCH --}}
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat...">
            </div>

            {{-- FILTER KATEGORI --}}
            <div class="filter-box">
                <i class="fa-solid fa-filter"></i>
                <select name="kategori" class="filter-select" onchange="this.form.submit()">
                    <option value=""
                        {{ request('kategori') == '' ? 'selected' : '' }}>
                        Semua Kategori
                    </option>

                    <option value="Obat Bebas"
                        {{ request('kategori') == 'Obat Bebas' ? 'selected' : '' }}>
                        Obat Bebas
                    </option>

                    <option value="Obat Bebas Terbatas"
                        {{ request('kategori') == 'Obat Bebas Terbatas' ? 'selected' : '' }}>
                        Obat Bebas Terbatas
                    </option>

                    <option value="Obat Keras"
                        {{ request('kategori') == 'Obat Keras' ? 'selected' : '' }}>
                        Obat Keras
                    </option>

                    <option value="Vitamin"
                        {{ request('kategori') == 'Vitamin' ? 'selected' : '' }}>
                        Vitamin
                    </option>

                    <option value="Herbal"
                        {{ request('kategori') == 'Herbal' ? 'selected' : '' }}>
                        Herbal
                    </option>
                </select>
            </div>

            {{-- FILTER SATUAN --}}
            <div class="filter-box">
                <i class="fa-solid fa-capsules"></i>
                <select name="satuan" class="filter-select" onchange="this.form.submit()">
                    <option value=""
                        {{ request('satuan') == '' ? 'selected' : '' }}>
                        Semua Satuan
                    </option>

                    <option value="Tablet"
                        {{ request('satuan') == 'Tablet' ? 'selected' : '' }}>
                        Tablet
                    </option>

                    <option value="Kapsul"
                        {{ request('satuan') == 'Kapsul' ? 'selected' : '' }}>
                        Kapsul
                    </option>

                    <option value="Strip"
                        {{ request('satuan') == 'Strip' ? 'selected' : '' }}>
                        Strip
                    </option>

                    <option value="Botol"
                        {{ request('satuan') == 'Botol' ? 'selected' : '' }}>
                        Botol
                    </option>

                    <option value="Sachet"
                        {{ request('satuan') == 'Sachet' ? 'selected' : '' }}>
                        Sachet
                    </option>

                    <option value="Tube"
                        {{ request('satuan') == 'Tube' ? 'selected' : '' }}>
                        Tube
                    </option>

                    <option value="Ampul"
                        {{ request('satuan') == 'Ampul' ? 'selected' : '' }}>
                        Ampul
                    </option>

                    <option value="Sirup"
                        {{ request('satuan') == 'Sirup' ? 'selected' : '' }}>
                        Sirup
                    </option>
                </select>
            </div>

            {{-- BUTTON TAMBAH --}}
            <a href="{{ url('/obat/create') }}" class="btn-tambah">
                <i class="fa-solid fa-circle-plus"></i>
                Tambah Data
            </a>
        </div>
    </form>
</div>

@if (session('success'))

<div class="alert-success">
    {{ session('success') }}
</div>

@endif

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($obats as $obat)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $obat->kode_obat }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kategori }}</td>
                <td>{{ $obat->satuan }}</td>
                <td>Rp. {{ number_format($obat->harga, 0, ',', '.') }}</td>
                <td class="action-buttons">
                    {{-- EDIT --}}
                    <a href="{{ url('/obat/edit/' . $obat->id) }}"
                        class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>

                    {{-- DELETE --}}
                    <form action="{{ url('/obat/delete/' . $obat->id) }}"
                        method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-data">
                    <i class="fa-solid fa-circle-info"></i>
                    Tidak ada data.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection