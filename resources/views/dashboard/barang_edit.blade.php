<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { background: #fff; padding: 20px 30px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; border-radius: 4px; border: 1px solid #ccc; }
        button { margin-top: 20px; padding: 10px 16px; background: #2196F3; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0b7dda; }
        .back-link { display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Barang</h2>

    @php
        if(auth()->user()->role === 'admin') {
            $updateRoute = route('admin.barang.update', $barang->id);
        } elseif(auth()->user()->role === 'user' || auth()->user()->role === 'petugas') {
            $updateRoute = route(auth()->user()->role.'.barang.update', $barang->id);
        } else {
            $updateRoute = '#';
        }
    @endphp

    <form method="POST" action="{{ $updateRoute }}">
        @csrf
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ $barang->tanggal }}" required>

        <label>Nama</label>
        <input type="text" name="nama" value="{{ $barang->nama }}" required>

        <label>Kode</label>
        <input type="text" name="kode" value="{{ $barang->kode }}" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="{{ $barang->jumlah }}" required>

        <label>Satuan</label>
        <input type="text" name="satuan" value="{{ $barang->satuan }}" required>

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ $barang->kategori }}" required>

        <button type="submit">Update</button>
    </form>

    @php
        $dashboardRoute = match(auth()->user()->role) {
            'admin' => route('admin.dashboard'),
            'user' => route('user.dashboard'),
            'petugas' => route('petugas.dashboard'),
            default => '#'
        };
    @endphp

    <a href="{{ $dashboardRoute }}" class="back-link">← Kembali ke Dashboard</a>
</div>
</body>
</html>
