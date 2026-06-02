@extends('layouts.sidebar')

@section('content')

<div class="form-header">
    {{-- BUTTON KEMBALI --}}
    <a href="{{ url('/transaksi') }}"
        class="btn-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
    <h1>Edit Transaksi</h1>
</div>

{{-- FORM --}}
<div class="form-container">
    <form action="{{ url('/transaksi/update/' . $transaksi->id) }}" method="POST">
        @csrf
        @method('PUT')
        {{-- PELANGGAN --}}
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" class="form-select" value="{{ $transaksi->pelanggan->nama_pelanggan }}" readonly>
            <input type="hidden" name="pelanggan_id" value="{{ $transaksi->pelanggan_id }}">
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

        {{-- BUTTON --}}
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Data
        </button>
    </form>
</div>

<script>
    // DATA OBAT
    const obatData =
        JSON.parse('{!! json_encode($obats) !!}');

    // INPUT
    const obatInput =
        document.getElementById('obatInput');

    const obatSuggestions =
        document.getElementById('obatSuggestions');

    const transaksiItems =
        document.getElementById('transaksiItems');

    const totalHarga =
        document.getElementById('totalHarga');

    // ITEMS LAMA TRANSAKSI
    let items = @json($items);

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

    // PILIH OBAT
    function pilihObat(nama, harga, id) {
        obatInput.value = '';
        obatSuggestions.innerHTML = '';

        // CEGAH DUPLICATE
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
                        <button type="button" class="qty-btn" onclick="kurangQty('${nama}')">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <span>${item.qty}</span>
                        <button type="button" class="qty-btn" onclick="tambahQty('${nama}')">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            `;
        }

        // SIMPAN ITEMS
        document.getElementById('itemsInput').value =JSON.stringify(items);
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
            'Rp. ' +
            total.toLocaleString('id-ID');

        // SIMPAN TOTAL
        document.getElementById('totalInput')
            .value = total;

    }

    // TAMBAH QTY
    function tambahQty(nama) {
        items[nama].qty++;
        renderItems();
    }

    // KURANG QTY
    function kurangQty(nama) {
        items[nama].qty--;
        // HAPUS ITEM
        if (items[nama].qty <= 0) {
            delete items[nama];
        }
        renderItems();
    }

    renderItems();
</script>

@endsection