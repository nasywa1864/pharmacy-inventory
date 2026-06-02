@extends('layouts.sidebar')

@section('content')

<div class="form-header">
    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/transaksi') }}"
        class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
    <h1>Tambah Transaksi</h1>
</div>

{{-- FORM --}}
<div class="form-container">
    <form action="{{ url('/transaksi/store') }}" method="POST">
        @csrf
        {{-- PELANGGAN --}}
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <div class="search-wrapper">
                <input type="text" id="pelangganInput" class="form-select" placeholder="Cari pelanggan...">
                <input type="hidden" id="pelangganId" name="pelanggan_id">
                <div class="suggestion-box" id="pelangganSuggestions">
                </div>
            </div>
        </div>

        {{-- OBAT --}}
        <div class="form-group">
            <label>Nama Obat</label>
            <div class="search-wrapper">
                <input type="text" id="obatInput" class="form-select" placeholder="Cari obat...">
                <div class="suggestion-box" id="obatSuggestions">
                </div>
            </div>
        </div>

        {{-- ITEM OBAT --}}
        <div class="transaksi-items" id="transaksiItems">
        </div>

        {{-- TANGGAL --}}
        <div class="form-group">
            <label>Tanggal Transaksi</label>
            <input type="date">
        </div>

        {{-- TOTAL --}}
        <div class="total-box">
            <h2>Total :</h2>
            <h1 id="totalHarga">Rp. 0</h1>
        </div>

        <input type="hidden" name="items" id="itemsInput">
        <input type="hidden" name="total_harga" id="totalInput">

        @if(session('error'))

        <div class="alert-danger">
            {{ session('error') }}
        </div>

        @endif

        {{-- BUTTON --}}
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Data
        </button>
    </form>
</div>

<script>
    const pelangganData = JSON.parse('{!! json_encode($pelanggans) !!}');

    const obatData = JSON.parse('{!! json_encode($obats) !!}');

    // INPUT
    const pelangganInput =
        document.getElementById('pelangganInput');
    const pelangganSuggestions =
        document.getElementById('pelangganSuggestions');
    const obatInput =
        document.getElementById('obatInput');
    const obatSuggestions =
        document.getElementById('obatSuggestions');
    const transaksiItems =
        document.getElementById('transaksiItems');
    const totalHarga =
        document.getElementById('totalHarga');
    let items = {};

    // SEARCH PELANGGAN
    pelangganInput.addEventListener('input', function() {
        const value = this.value.toLowerCase();
        pelangganSuggestions.innerHTML = '';
        if (value === '') return;
        pelangganData.forEach(function(pelanggan) {
            if (pelanggan.nama_pelanggan
                .toLowerCase()
                .includes(value)) {
                pelangganSuggestions.innerHTML += `
                    <div class="suggestion-item"
                        onclick="pilihPelanggan(
                            '${pelanggan.nama_pelanggan}',
                            ${pelanggan.id}
                        )">
                        ${pelanggan.nama_pelanggan}
                    </div>
                `;
            }
        });
    });

    function pilihPelanggan(nama, id) {
        pelangganInput.value = nama;
        document.getElementById('pelangganId').value = id;
        pelangganSuggestions.innerHTML = '';
    }

    // SEARCH OBAT
    obatInput.addEventListener('input', function() {
        const value = this.value.toLowerCase();
        obatSuggestions.innerHTML = '';
        if (value === '') return;
        obatData.forEach(function(obat) {
            if (obat.nama_obat.toLowerCase().includes(value)) {
                obatSuggestions.innerHTML += `
                    <div class="suggestion-item"
                        onclick="pilihObat(
                            '${obat.nama_obat}',
                            ${obat.harga},
                            ${obat.id}
                        )">
                            ${obat.nama_obat}
                    </div>
                `;
            }
        });
    });

    function pilihObat(nama, harga, id) {
        obatInput.value = '';
        obatSuggestions.innerHTML = '';
        if (items[nama]) return;
        items[nama] = {
            id: id,
            qty: 1,
            harga: harga
        };
        renderItems();
    }

    // RENDER ITEM
    function renderItems() {
        transaksiItems.innerHTML = '';
        for (let nama in items) {
            const item = items[nama];
            transaksiItems.innerHTML += `
                <div class="item-card">
                    <div class="item-info">
                        <h3>${nama}</h3>
                        <p>
                            Rp. ${Number(item.harga).toLocaleString('id-ID')}
                        </p>
                    </div>

                    <div class="qty-box">
                        <button type="button"
                                class="qty-btn"
                                onclick="kurangQty('${nama}')">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <span>${item.qty}</span>
                        <button type="button"
                                class="qty-btn"
                                onclick="tambahQty('${nama}')">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            `;
        }
        document.getElementById('itemsInput').value = JSON.stringify(items);

        updateTotal();
    }

    // TOTAL
    function updateTotal() {
        let total = 0;
        for (let nama in items) {
            const item = items[nama];
            total += item.qty * item.harga;
        }
        totalHarga.innerText =
            'Rp. ' + total.toLocaleString('id-ID');

        document.getElementById('totalInput').value = total;

    }

    // QTY
    function tambahQty(nama) {
        items[nama].qty++;
        renderItems();
    }

    function kurangQty(nama) {
        items[nama].qty--;
        if (items[nama].qty <= 0) {
            delete items[nama];
        }
        renderItems();
    }
</script>

@endsection