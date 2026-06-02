@extends('layouts.sidebar')

@section('content')

<div class="form-header">

    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/pelanggan') }}"
        class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
    <h1>Tambah Data Pelanggan</h1>
</div>

{{-- FORM --}}
<div class="form-container">
    <form action="{{ url('/pelanggan/store') }}"
        method="POST">
        @csrf

        {{-- NAMA --}}
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" placeholder="Masukkan nama pelanggan" required>
        </div>

        {{-- NO TELP --}}
        <div class="form-group">
            <label>No Telp</label>
            <input type="text" name="no_telp" placeholder="Masukkan nomor telepon" required>
        </div>

        {{-- ALAMAT --}}
        <div class="form-group">

            <label>Alamat</label>
            <textarea name="alamat" rows="5" placeholder="Masukkan alamat pelanggan" required></textarea>
        </div>

        {{-- BUTTON --}}
        <button type="submit"
            class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Data
        </button>
    </form>
</div>

@endsection