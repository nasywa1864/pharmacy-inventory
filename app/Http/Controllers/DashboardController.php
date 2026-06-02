<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Stok;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendapatan =
            Transaksi::sum('total_harga');

        $totalTransaksi =
            Transaksi::count();

        $totalObat =
            Obat::count();

        $totalPelanggan =
            Pelanggan::count();

        $stokMenipis = Obat::with('stok')
            ->get()
            ->filter(function ($obat) {

                return $obat->stok->sum('jumlah_stok') <= 10;
            });

        $kadaluwarsa =
            Stok::with('obat')
            ->whereDate(
                'tanggal_kadaluarsa',
                '<=',
                Carbon::now()->addDays(7)
            )
            ->get();

        return view(
            'pages.dashboard',
            compact(
                'totalPendapatan',
                'totalTransaksi',
                'totalObat',
                'totalPelanggan',
                'stokMenipis',
                'kadaluwarsa'
            )
        );
    }
}
