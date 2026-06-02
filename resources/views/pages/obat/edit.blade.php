@extends('layouts.sidebar')

@section('content')

<div class="form-header">

    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/obat') }}" class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>

    <h1>Edit Data Obat</h1>

</div>

<div class="form-container">

    <form action="{{ url('/obat/update/' . $obat->id) }}" method="POST">

        @csrf
        @method('PUT')

        {{-- KODE OBAT --}}
        <div class="form-group">
            <label>Kode Obat</label>

            <input type="text"
                   value="{{ $obat->kode_obat }}"
                   disabled>
        </div>

        {{-- NAMA OBAT --}}
        <div class="form-group">
            <label>Nama Obat</label>

            <input type="text"
                   name="nama_obat"
                   value="{{ $obat->nama_obat }}">
        </div>

        {{-- KATEGORI --}}
        <div class="form-group">
            <label>Kategori</label>

            <select name="kategori">

                <option value="Obat Bebas"
                    {{ $obat->kategori == 'Obat Bebas' ? 'selected' : '' }}>
                    Obat Bebas
                </option>

                <option value="Obat Bebas Terbatas"
                    {{ $obat->kategori == 'Obat Bebas Terbatas' ? 'selected' : '' }}>
                    Obat Bebas Terbatas
                </option>

                <option value="Obat Keras"
                    {{ $obat->kategori == 'Obat Keras' ? 'selected' : '' }}>
                    Obat Keras
                </option>

                <option value="Vitamin"
                    {{ $obat->kategori == 'Vitamin' ? 'selected' : '' }}>
                    Vitamin
                </option>

                <option value="Herbal"
                    {{ $obat->kategori == 'Herbal' ? 'selected' : '' }}>
                    Herbal
                </option>

            </select>
        </div>

        {{-- SATUAN --}}
        <div class="form-group">
            <label>Satuan</label>

            <select name="satuan">

                <option value="Tablet"
                    {{ $obat->satuan == 'Tablet' ? 'selected' : '' }}>
                    Tablet
                </option>

                <option value="Kapsul"
                    {{ $obat->satuan == 'Kapsul' ? 'selected' : '' }}>
                    Kapsul
                </option>

                <option value="Strip"
                    {{ $obat->satuan == 'Strip' ? 'selected' : '' }}>
                    Strip
                </option>

                <option value="Botol"
                    {{ $obat->satuan == 'Botol' ? 'selected' : '' }}>
                    Botol
                </option>

                <option value="Sachet"
                    {{ $obat->satuan == 'Sachet' ? 'selected' : '' }}>
                    Sachet
                </option>

                <option value="Tube"
                    {{ $obat->satuan == 'Tube' ? 'selected' : '' }}>
                    Tube
                </option>

                <option value="Ampul"
                    {{ $obat->satuan == 'Ampul' ? 'selected' : '' }}>
                    Ampul
                </option>

                <option value="Sirup"
                    {{ $obat->satuan == 'Sirup' ? 'selected' : '' }}>
                    Sirup
                </option>

            </select>
        </div>

        {{-- HARGA --}}
        <div class="form-group">
            <label>Harga</label>

            <input type="number"
                   name="harga"
                   value="{{ $obat->harga }}">
        </div>

        {{-- BUTTON --}}
        <button type="submit" class="btn-simpan">
            Update Data
        </button>

    </form>

</div>

@endsection