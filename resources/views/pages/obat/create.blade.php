@extends('layouts.sidebar')

@section('content')

<div class="form-header">

    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/obat') }}" class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>

    <h1>Tambah Data Obat</h1>

</div>

<div class="form-container">

    <form action="{{ url('/obat/store') }}" method="POST">

        @csrf

        {{-- NAMA OBAT --}}
        <div class="form-group">
            <label>Nama Obat</label>

            <input type="text"
                name="nama_obat"
                placeholder="Masukkan nama obat">
        </div>

        {{-- KATEGORI --}}
        <div class="form-group">
            <label>Kategori</label>

            <select name="kategori">
                <option value="">-- Pilih Kategori --</option>
                <option value="Obat Bebas">Obat Bebas</option>
                <option value="Obat Bebas Terbatas">Obat Bebas Terbatas</option>
                <option value="Obat Keras">Obat Keras</option>
                <option value="Vitamin">Vitamin</option>
                <option value="Herbal">Herbal</option>
            </select>
        </div>

        {{-- SATUAN --}}
        <div class="form-group">
            <label>Satuan</label>

            <select name="satuan">
                <option value="">-- Pilih Satuan --</option>
                <option value="Tablet">Tablet</option>
                <option value="Kapsul">Kapsul</option>
                <option value="Strip">Strip</option>
                <option value="Botol">Botol</option>
                <option value="Sachet">Sachet</option>
                <option value="Tube">Tube</option>
                <option value="Ampul">Ampul</option>
                <option value="Sirup">Sirup</option>
            </select>
        </div>

        {{-- HARGA --}}
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" placeholder="Masukkan harga obat">
        </div>

        {{-- BUTTON --}}
        <button type="submit" class="btn-simpan">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Data
        </button>
    </form>
</div>

@endsection