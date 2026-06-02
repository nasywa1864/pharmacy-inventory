@extends('layouts.sidebar')

@section('content')

<div class="form-header">
    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/pelanggan') }}"
       class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
    <h1>Edit Data Pelanggan</h1>
</div>

{{-- FORM --}}
<div class="form-container">
    <form action="{{ url('/pelanggan/update/' . $pelanggan->id) }}"method="POST">

        @csrf
        @method('PUT')

        {{-- NAMA --}}
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ $pelanggan->nama_pelanggan }}" required>
        </div>

        {{-- JENIS KELAMIN --}}
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki" {{ $pelanggan->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $pelanggan->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        {{-- NO TELP --}}
        <div class="form-group">
            <label>No Telp</label>
            <input type="text" name="no_telp" value="{{ $pelanggan->no_telp }}" required>
        </div>

        {{-- ALAMAT --}}
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="5" required>{{ $pelanggan->alamat }}</textarea>
        </div>

        {{-- BUTTON --}}
        <button type="submit"
                class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i>
            Update Data
        </button>
    </form>
</div>

@endsection