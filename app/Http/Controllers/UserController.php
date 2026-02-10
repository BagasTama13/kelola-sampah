<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class UserController extends Controller
{
    // Simpan Barang
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|string',
            'kode' => 'required|string',
            'jumlah' => 'required|integer',
            'satuan' => 'required|string',
            'kategori' => 'required|string',
        ]);

        Barang::create($request->only(['tanggal','nama','kode','jumlah','satuan','kategori']));

        return redirect()->route('user.dashboard')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Form edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('dashboard.user_barang_edit', compact('barang'));
    }

    // Update Barang
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|string',
            'kode' => 'required|string',
            'jumlah' => 'required|integer',
            'satuan' => 'required|string',
            'kategori' => 'required|string',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->only(['tanggal','nama','kode','jumlah','satuan','kategori']));

        return redirect()->route('user.dashboard')->with('success', 'Barang berhasil diperbarui!');
    }
}
