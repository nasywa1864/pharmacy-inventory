<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        // SEARCH
        if ($request->search) {

            $query->where('nama_pelanggan', 'like', '%' . $request->search . '%')
                ->orWhere('no_telp', 'like', '%' . $request->search . '%');
        }

        $pelanggans = $query->orderBy('nama_pelanggan', 'asc')->get();

        return view('pages.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pages.pelanggan.create');
    }

    public function store(Request $request)
    {
        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    // halaman edit
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pages.pelanggan.edit', compact('pelanggan'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
