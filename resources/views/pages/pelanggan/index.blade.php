@extends('layouts.sidebar')

@section('content')

@if (session('success'))

<div class="alert-success">
    {{ session('success') }}
</div>

@endif

{{-- HEADER --}}
<div class="obat-header">

    <h1>Data Pelanggan</h1>

    <form action="{{ url('/pelanggan') }}" method="GET">
        <div class="top-table">
            {{-- SEARCH --}}
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pelanggan...">
            </div>

            {{-- BUTTON TAMBAH --}}
            <a href="{{ url('/pelanggan/create') }}"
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
                <th>Nama Pelanggan</th>
                <th>Jenis Kelamin</th>
                <th>No Telp</th>
                <th>Alamat</th>
                <th>Actions</th>
            </tr>
        </thead>

        {{-- TABLE BODY --}}
        <tbody>
            @forelse ($pelanggans as $pelanggan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pelanggan->nama_pelanggan }}</td>
                <td>{{ $pelanggan->jenis_kelamin }}</td>
                <td>{{ $pelanggan->no_telp }}</td>
                <td>{{ $pelanggan->alamat }}</td>
                <td class="action-buttons">
                    {{-- EDIT --}}
                    <a href="{{ url('/pelanggan/edit/' . $pelanggan->id) }}"
                        class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    {{-- DELETE --}}
                    <form action="{{ url('/pelanggan/delete/' . $pelanggan->id) }}"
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
                <td colspan="5"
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