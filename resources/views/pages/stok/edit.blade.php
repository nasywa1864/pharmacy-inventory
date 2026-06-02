@extends('layouts.sidebar')

@section('content')

<div class="form-header">
    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/stok') }}"
        class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
    <h1>Edit Data Stok</h1>
</div>

{{-- FORM --}}
<div class="form-container">
    <form action="{{ url('/stok/update/' . $stok->id) }}"
        method="POST">
        @csrf
        @method('PUT')

        {{-- NAMA OBAT --}}
        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" class="form-select" value="{{ $stok->obat->nama_obat }}" readonly>
            <input type="hidden" name="obat_id" value="{{ $stok->obat_id }}">
        </div>

        {{-- TANGGAL MASUK --}}
        <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ $stok->tanggal_masuk }}" required>
        </div>

        {{-- TANGGAL KADALUARSA --}}
        <div class="form-group">
            <label>Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" value="{{ $stok->tanggal_kadaluarsa }}" required>
        </div>

        {{-- JUMLAH STOK --}}
        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="jumlah_stok" value="{{ $stok->jumlah_stok }}" required>
        </div>

        {{-- BUTTON --}}
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i>
            Update Data
        </button>
    </form>
</div>

@endsection