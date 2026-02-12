<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    
    public function index()
    {
        $barangs = Barang::simplePaginate(10);
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'Nama_Barang' => 'required|string|max:225',
            'Harga_Barang' => 'required|numeric',
        ]);

        Barang::create([
            'Nama_Barang' => $request->Nama_Barang,
            'Harga_Barang' => $request->Harga_Barang,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $barangs = Barang::findOrFail($id);
        return view('barang.edit', compact('barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_Barang' => 'required|string|max:225',
            'Harga_Barang' => 'required|numeric',
        ]);

        $barangs = Barang::findOrFail($id);

        $barangs->update([
            'Nama_Barang' => $request->Nama_Barang,
            'Harga_Barang' => $request->Harga_Barang,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang Berhasil Diupdate');
    }

    public function destroy($id)
    {
        Barang::destroy($id);

        return redirect()->route('barang.index')
            ->with('success', 'Barang Berhasil Dihapus');
    }
}