<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stok;
use App\Models\Obat;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = Stok::with('obat')->where('jumlah_stok', '>', 0);

        // SEARCH
        if ($request->search) {

            $query->whereHas('obat', function ($q) use ($request) {

                $q->where('nama_obat', 'like', '%' . $request->search . '%');
            });
        }

        $stoks = $query->join(
                'obats',
                'stoks.obat_id',
                '=',
                'obats.id'
            )
            ->orderBy(
                'obats.nama_obat',
                'asc'
            )
            ->select('stoks.*')
            ->get();

        return view('pages.stok.index', compact('stoks'));
    }

    // halaman create
    public function create()
    {
        $obats = Obat::all();

        return view('pages.stok.create', compact('obats'));
    }

    // simpan data
    public function store(Request $request)
    {
        Stok::create([
            'obat_id' => $request->obat_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            'jumlah_stok' => $request->jumlah_stok,
        ]);

        return redirect('/stok')->with('success', 'Data stok berhasil ditambahkan.');
    }

    // halaman edit
    public function edit($id)
    {
        $stok = Stok::findOrFail($id);

        $obats = Obat::all();

        return view('pages.stok.edit', compact('stok', 'obats'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $stok = Stok::findOrFail($id);

        $stok->update([
            'obat_id' => $request->obat_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            'jumlah_stok' => $request->jumlah_stok,
        ]);

        return redirect('/stok')->with('success', 'Data stok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $stok = Stok::findOrFail($id);

        $stok->delete();

        return redirect('/stok')->with('success', 'Data stok berhasil dihapus.');
    }
}
