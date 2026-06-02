<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Obat;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Stok;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('pelanggan');

        // SEARCH
        if ($request->search) {
            $query->whereHas('pelanggan', function ($q)
            use ($request) {
                $q->where(
                    'nama_pelanggan',
                    'like',
                    '%' . $request->search . '%'
                );
            });
        }

        $transaksis = $query->latest()->get();
        return view(
            'pages.transaksi.index',
            compact('transaksis')
        );
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $obats = Obat::all();
        return view('pages.transaksi.create', compact('pelanggans', 'obats'));
    }

    public function store(Request $request)
    {
        $items = json_decode($request->items, true);

        foreach ($items as $nama => $item) {

            $totalStok = Stok::where(
                'obat_id',
                $item['id']
            )->sum('jumlah_stok');

            if ($totalStok < $item['qty']) {

                return back()->with(
                    'error',
                    'Stok ' . $nama . ' tidak mencukupi.'
                );
            }
        }

        // SIMPAN TRANSAKSI
        $transaksi = Transaksi::create([

            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_transaksi' => now(),
            'total_harga' => $request->total_harga,

        ]);

        // AMBIL ITEMS
        $items =
            json_decode($request->items, true);

        // LOOP ITEMS
        foreach ($items as $nama => $item) {

            DetailTransaksi::create([

                'transaksi_id' => $transaksi->id,
                'obat_id' => $item['id'],
                'jumlah_item' => $item['qty'],
                'subtotal' => $item['qty'] * $item['harga'],

            ]);

            // KURANGI STOK
            $sisaQty = $item['qty'];

            $stoks = Stok::where(
                'obat_id',
                $item['id']
            )
                ->where('jumlah_stok', '>', 0)
                ->orderBy('tanggal_kadaluarsa', 'asc')
                ->get();

            foreach ($stoks as $stok) {

                if ($sisaQty <= 0) {
                    break;
                }

                if ($stok->jumlah_stok >= $sisaQty) {

                    $stok->jumlah_stok -= $sisaQty;
                    $stok->save();

                    $sisaQty = 0;
                } else {

                    $sisaQty -= $stok->jumlah_stok;

                    $stok->jumlah_stok = 0;
                    $stok->save();
                }
            }
        }

        return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with(
            'detailTransaksis.obat',
            'pelanggan'
        )->findOrFail($id);

        $obats = Obat::all();
        $items = [];
        foreach ($transaksi->detailTransaksis as $detail) {
            $items[$detail->obat->nama_obat] = [
                'id' => $detail->obat_id,
                'qty' => $detail->jumlah_item,
                'harga' =>
                $detail->subtotal / $detail->jumlah_item
            ];
        }

        return view(
            'pages.transaksi.edit',
            compact(
                'transaksi',
                'obats',
                'items'
            )
        );
    }

    public function update(Request $request, $id)
    {
        // CARI TRANSAKSI
        $transaksi =
            Transaksi::findOrFail($id);

        // UPDATE TRANSAKSI
        $transaksi->update([
            'total_harga' => $request->total_harga,
        ]);

        // HAPUS DETAIL LAMA
        DetailTransaksi::where('transaksi_id', $transaksi->id)->delete();

        // AMBIL ITEMS BARU
        $items =
            json_decode($request->items, true);

        // SIMPAN DETAIL BARU
        foreach ($items as $nama => $item) {

            DetailTransaksi::create([

                'transaksi_id' => $transaksi->id,
                'obat_id' => $item['id'],
                'jumlah_item' => $item['qty'],
                'subtotal' => $item['qty'] * $item['harga'],
            ]);
        }

        return redirect('/transaksi')->with('success', 'Transaksi berhasil diupdate.');
    }

    public function download($id)
    {
        $transaksi = Transaksi::with(
            'pelanggan',
            'detailTransaksis.obat'
        )->findOrFail($id);

        $pdf = Pdf::loadView(
            'pages.transaksi.struk',
            compact('transaksi')
        );

        return $pdf->download(
            'struk-transaksi.pdf'
        );
    }
}
