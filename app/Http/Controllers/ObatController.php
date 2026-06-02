<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    // halaman data obat
    public function index(Request $request)
    {
        $query = Obat::query();

        // SEARCH
        if ($request->search) {
            $query->where('nama_obat', 'like', '%' . $request->search . '%');
        }

        // FILTER KATEGORI
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // FILTER SATUAN
        if ($request->satuan) {
            $query->where('satuan', $request->satuan);
        }

        $obats = $query->orderBy('nama_obat', 'asc')->get();

        return view('pages.obat.index',compact('obats'));
    }

    // halaman form tambah
    public function create()
    {
        return view('pages.obat.create');
    }

    // simpan data
    public function store(Request $request)
    {
        // generate kode obat otomatis
        $lastObat = Obat::latest()->first();

        $number = $lastObat ? $lastObat->id + 1 : 1;

        $kodeObat = 'OBT' . str_pad($number, 3, '0', STR_PAD_LEFT);

        // simpan data
        Obat::create([
            'kode_obat' => $kodeObat,
            'nama_obat' => $request->nama_obat,
            'kategori' => $request->kategori,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
        ]);

        return redirect('/obat')->with('success', 'Data berhasil ditambahkan.');
    }

    // halaman edit
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);

        return view('pages.obat.edit', compact('obat'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);

        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kategori' => $request->kategori,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
        ]);

        return redirect('/obat')->with('success', 'Data berhasil di update.');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);

        $obat->delete();

        return redirect('/obat')->with('success', 'Data telah dihapus.');
    }
}
