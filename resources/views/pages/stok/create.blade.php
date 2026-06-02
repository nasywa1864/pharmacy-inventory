@extends('layouts.sidebar')

@section('content')

<div class="form-header">

    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/stok') }}"
        class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
    <h1>Tambah Data Stok</h1>
</div>

{{-- FORM --}}
<div class="form-container">
    <form action="{{ url('/stok/store') }}"
        method="POST">
        @csrf
        {{-- NAMA OBAT --}}
        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" id="obatInput" class="form-select" placeholder="Cari obat...">
            <input type="hidden" id="obatId" name="obat_id">
            <div class="suggestion-box"
                id="obatSuggestions">
            </div>
        </div>

        {{-- TANGGAL MASUK --}}
        <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" required>
        </div>

        {{-- TANGGAL KADALUARSA --}}
        <div class="form-group">
            <label>Tanggal Kadaluarsa</label>
            <input type="date" name="tanggal_kadaluarsa" required>
        </div>

        {{-- JUMLAH STOK --}}
        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="jumlah_stok" placeholder="Masukkan jumlah stok" required>
        </div>

        {{-- BUTTON --}}
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Data
        </button>
    </form>
</div>

<script>

    // DATA OBAT
    const obatData = JSON.parse('{!! json_encode($obats) !!}');

    // ELEMENT
    const obatInput =
        document.getElementById('obatInput');

    const obatSuggestions =
        document.getElementById('obatSuggestions');

    // SEARCH
    obatInput.addEventListener('input', function(){

        const value =
            this.value.toLowerCase();

        obatSuggestions.innerHTML = '';

        if(value === '') return;

        obatData.forEach(function(obat){

            if(obat.nama_obat
                .toLowerCase()
                .includes(value)){

                obatSuggestions.innerHTML += `

                    <div class="suggestion-item"
                         onclick="pilihObat(
                            '${obat.nama_obat}',
                            ${obat.id}
                         )">

                        ${obat.nama_obat}

                    </div>

                `;

            }

        });

    });

    // PILIH OBAT
    function pilihObat(nama, id){

        obatInput.value = nama;

        document.getElementById('obatId')
            .value = id;

        obatSuggestions.innerHTML = '';

    }

</script>

@endsection