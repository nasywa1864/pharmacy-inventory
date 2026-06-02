@extends('layouts.sidebar')

@section('content')

@if (session('success'))

<div class="alert-success">
    {{ session('success') }}
</div>

@endif

{{-- HEADER --}}
<div class="obat-header">

    <h1>Data Transaksi</h1>
    <form action="{{ url('/transaksi') }}" method="GET">
        <div class="top-table">
            {{-- SEARCH --}}
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari transaksi...">
            </div>
            {{-- BUTTON TAMBAH --}}
            <a href="{{ url('/transaksi/create') }}"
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
                <th>Tanggal Transaksi</th>
                <th>Total Harga</th>
                <th>Detail</th>
                <th>Actions</th>
            </tr>
        </thead>
        {{-- TABLE BODY --}}
        <tbody>
            @forelse ($transaksis as $transaksi)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d/m/Y') }}</td>
                <td>Rp. {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>

                {{-- DETAIL --}}
                <td>
                    <button class="btn-detail" onclick="showDetail({{ $transaksi->id }})">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </td>

                {{-- ACTION --}}
                <td class="action-buttons">
                    <a href="{{ url('/transaksi/edit/' . $transaksi->id) }}"
                        class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <button type="button" class="btn-download" onclick="downloadStruk({{ $transaksi->id }})">
                        <i class="fa-solid fa-download"></i>
                    </button>
                </td>
            </tr>

            <script>
                window.detailData = window.detailData || {};
                window.detailData[{{$transaksi->id}}] = {
                    pelanggan: "{{ $transaksi->pelanggan->nama_pelanggan }}",
                    total: {{$transaksi->total_harga}},
                    items: [
                        @foreach($transaksi->detailTransaksis as $detail)
                        {
                            nama: "{{ $detail->obat->nama_obat }}",
                            qty: {{$detail->jumlah_item}},
                            subtotal: {{$detail->subtotal}}
                        },
                        @endforeach
                    ]
                };
            </script>

            @empty
            <tr>
                <td colspan="6" class="empty-data">
                    <i class="fa-solid fa-circle-info"></i>
                    Tidak ada data.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL DETAIL --}}
<div class="modal-detail" id="modalDetail">
    <div class="modal-content">

        {{-- HEADER --}}
        <div class="modal-header">
            <h2>Detail Transaksi</h2>
        </div>

        {{-- BODY --}}
        <div class="modal-body" id="modalBody">
        </div>

        {{-- FOOTER --}}
        <div class="modal-footer">
            <button type="button"
                class="btn-tutup"
                onclick="closeModal()">
                Tutup
            </button>
        </div>
    </div>
</div>

<div id="receipt" class="receipt-download">
</div>

<script>

    function showDetail(id){
        const data = window.detailData[id];
        let html = `
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
        `;

        let totalQty = 0;
        data.items.forEach(function(item){
            totalQty += item.qty;
            html += `
                <tr>
                    <td>${item.nama}</td>
                    <td>${item.qty}</td>
                    <td>
                        Rp.
                        ${Number(item.subtotal)
                            .toLocaleString('id-ID')}
                    </td>
                </tr>
            `;
        });
        html += `
                </tbody>
            </table>
            <div class="total-detail">
                <span>
                    Total (${totalQty} Item)
                </span>
                <span>
                    Rp. ${Number(data.total).toLocaleString('id-ID')}
                </span>
            </div>
        `;
        document.getElementById('modalBody').innerHTML = html;
        document.getElementById('modalDetail').style.display = 'flex';
    }

    function closeModal(){
        document.getElementById('modalDetail').style.display = 'none';
    }
</script>

<script>

    async function downloadStruk(id){

        // AMBIL DATA
        const data =
            window.detailData[id];

        // HTML RECEIPT
        let html = `

            <div class="receipt-header">

                <h2>
                    Crystal Pharmacy
                </h2>

                <p>
                    Jl. Crystal No. 1
                </p>

                <p>
                    Telp. 08123456789
                </p>

            </div>

            <div class="receipt-line"></div>

            <p>
                Pelanggan :
                ${data.pelanggan}
            </p>

            <p>
                ${new Date().toLocaleDateString('id-ID')}
            </p>

            <div class="receipt-line"></div>

        `;

        // LOOP ITEM
        data.items.forEach(function(item){

            html += `

                <div class="receipt-item">

                    <div class="receipt-item-top">

                        <span>
                            ${item.nama}
                        </span>

                        <span>

                            Rp.
                            ${Number(item.subtotal)
                                .toLocaleString('id-ID')}

                        </span>

                    </div>

                    <div class="receipt-item-bottom">

                        ${item.qty} x

                    </div>

                </div>

            `;

        });

        // TOTAL
        html += `

            <div class="receipt-line"></div>

            <div class="receipt-total">

                <span>
                    TOTAL
                </span>

                <span>

                    Rp.
                    ${Number(data.total)
                        .toLocaleString('id-ID')}

                </span>

            </div>

            <div class="receipt-line"></div>

            <div class="receipt-footer">

                Thank You for the Order

            </div>

        `;

        // MASUKKAN KE DIV RECEIPT
        const receipt =
            document.getElementById('receipt');

        receipt.innerHTML = html;

        // SCREENSHOT RECEIPT
        const canvas =
            await html2canvas(receipt, {

                backgroundColor: '#ffffff',

                scale: 3

            });

        // DOWNLOAD PNG
        const link =
            document.createElement('a');

        link.download =
            'struk-transaksi.png';

        link.href =
            canvas.toDataURL('image/png');

        link.click();

    }

</script>

@endsection