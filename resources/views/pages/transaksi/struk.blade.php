<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: sans-serif;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .total {
            margin-top: 20px;
            text-align: left;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>
        Crystal Pharmacy
    </h2>
    <p>
        Tanggal :
        {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d/m/Y') }}
    </p>
    <p>
        Pelanggan :
        {{ $transaksi->pelanggan->nama_pelanggan }}
    </p>
    <table>
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksis as $detail)
            <tr>
                <td>{{ $detail->obat->nama_obat }}</td>
                <td>{{ $detail->jumlah_item }}</td>
                <td>Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="total">
        Total :
        Rp.
        {{ number_format($transaksi->total_harga, 0, ',', '.') }}
    </div>
</body>
</html>