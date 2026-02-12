<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggans = Pelanggan::simplePaginate(10);
        return view('pelanggan.index', compact('pelanggans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Nama_Pelanggan' => 'required|string|max:50',
            'Alamat' => 'required|string|max:100',
        ]);

        Pelanggan::create([
            'Nama_Pelanggan' => $request->Nama_Pelanggan,
            'Alamat' => $request->Alamat,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan Berhasil Ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_Pelanggan' => 'required|string|max:50',
            'Alamat' => 'required|string|max:100',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'Nama_Pelanggan' => $request->Nama_Pelanggan,
            'Alamat' => $request->Alamat,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Pelanggan::destroy($id);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan Berhasil Dihapus');
    }
}
