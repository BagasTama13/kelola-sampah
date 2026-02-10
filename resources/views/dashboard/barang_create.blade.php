<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { background: #fff; padding: 20px 30px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; border-radius: 4px; border: 1px solid #ccc; }
        button { margin-top: 20px; padding: 10px 16px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #45a049; }
        .back-link { display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Barang</h2>

    @php
        if(auth()->user()->role === 'admin') {
            $storeRoute = route('admin.barang.store');
        } elseif(auth()->user()->role === 'user') {
            $storeRoute = route('user.barang.store');
        } else {
            $storeRoute = '#';
        }
    @endphp

    <form method="POST" action="{{ $storeRoute }}">
        @csrf
        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <label>Nama</label>
        <input type="text" name="nama" placeholder="Nama Barang" required>

        <label>Kode</label>
        <input type="text" name="kode" placeholder="Kode Barang" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" placeholder="Jumlah" required>

        <label>Satuan</label>
        <input type="text" name="satuan" placeholder="Satuan" required>

        <label>Kategori</label>
        <input type="text" name="kategori" placeholder="Kategori" required>

        <button type="submit">Simpan</button>
    </form>

    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
</div>
</body>
</html>
