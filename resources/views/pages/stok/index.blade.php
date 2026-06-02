@extends('layouts.sidebar')
@section('content')

@if (session('success'))

<div class="alert-success">
    {{ session('success') }}
</div>

@endif

{{-- HEADER --}}
<div class="obat-header">

    <h1>Stok Obat</h1>
    <form action="{{ url('/stok') }}" method="GET">
        <div class="top-table">

            {{-- SEARCH --}}
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat...">
            </div>

            {{-- BUTTON TAMBAH --}}
            <a href="{{ url('/stok/create') }}"
                class="btn-tambah">
                <i class="fa-solid fa-circle-plus"></i>
                Tambah Data
            </a>
        </div>
    </form>
</div>

{{-- TABLE --}}
<div class="table-container">
    <table>
        {{-- TABLE HEADER --}}
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Kadaluarsa</th>
                <th>Jumlah Stok</th>
                <th>Actions</th>
            </tr>
        </thead>

        {{-- TABLE BODY --}}
        <tbody>
            @forelse ($stoks as $stok)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $stok->obat->nama_obat }}</td>
                <td>{{ \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($stok->tanggal_kadaluarsa)->format('d/m/Y') }}</td>
                <td>{{ $stok->jumlah_stok }}</td>
                <td class="action-buttons">
                    {{-- EDIT --}}
                    <a href="{{ url('/stok/edit/' . $stok->id) }}"
                        class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>

                    {{-- DELETE --}}
                    <form action="{{ url('/stok/delete/' . $stok->id) }}"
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
                <td colspan="6"
                    class="empty-data">
                    <i class="fa-solid fa-circle-info"></i>
                    Tidak ada data.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection