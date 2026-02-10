<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class AdminController extends Controller
{
    // Tampilkan semua barang
    public function index()
    {
        $barangs = Barang::all();
        return view('dashboard.admin', compact('barangs'));
    }

    // Form tambah barang
    public function create()
    {
        return view('dashboard.barang_create');
    }

    // Simpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|string',
            'kode' => 'required|string|unique:barangs,kode',
            'jumlah' => 'required|integer',
            'satuan' => 'required|string',
            'kategori' => 'required|string',
        ]);

        Barang::create($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Barang berhasil ditambahkan');
    }

    // Form edit barang
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('dashboard.barang_edit', compact('barang'));
    }

    // Update barang
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|string',
            'kode' => 'required|string|unique:barangs,kode,' . $id,
            'jumlah' => 'required|integer',
            'satuan' => 'required|string',
            'kategori' => 'required|string',
        ]);

        $barang->update($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Barang berhasil diupdate');
    }
}
