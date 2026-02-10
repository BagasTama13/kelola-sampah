@extends('layouts.app')

@section('title', 'Dashboard Admin')
    <!-- Navbar -->
<nav class="bg-cyan-500 p-4 flex justify-between items-center">
    <h1 class="text-white font-bold">Dashboard</h1>

    <form method="GET" class="flex" action="">
        <input type="text" name="search" placeholder="Cari barang..." value="{{ request('search') }}" class="rounded-l px-2 py-1 border-none focus:outline-none">
        <button type="submit" class="bg-white text-cyan-500 px-3 rounded-r font-semibold">Search</button>
        @if(request('search'))
            <a href="{{ route('user.dashboard') }}" class="ml-2 bg-white text-cyan-500 px-3 py-1 rounded font-semibold">
                Reset
            </a>
        @endif
    </form>

       

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="bg-white text-cyan-500 px-3 rounded font-semibold">Logout</button>
    </form>
</nav>
@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="text-2xl font-bold">Dashboard USER</h2>
    <a href="{{ route('admin.barang.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">➕ Tambah Barang</a>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded shadow">
        <thead>
            <tr class="bg-gray-200 text-gray-700">
                <th class="py-2 px-4">No</th>
                <th class="py-2 px-4">Tanggal</th>
                <th class="py-2 px-4">Nama</th>
                <th class="py-2 px-4">Kode</th>
                <th class="py-2 px-4">Jumlah</th>
                <th class="py-2 px-4">Satuan</th>
                <th class="py-2 px-4">Kategori</th>
                <th class="py-2 px-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $index => $b)
            <tr class="border-b hover:bg-gray-100">
                <td class="py-2 px-4 text-center">{{ $index + 1 }}</td>
                <td class="py-2 px-4 text-center">{{ $b->tanggal }}</td>
                <td class="py-2 px-4 text-center">{{ $b->nama }}</td>
                <td class="py-2 px-4 text-center">{{ $b->kode }}</td>
                <td class="py-2 px-4 text-center">{{ $b->jumlah }}</td>
                <td class="py-2 px-4 text-center">{{ $b->satuan }}</td>
                <td class="py-2 px-4 text-center">{{ $b->kategori }}</td>
                <td class="py-2 px-4 text-center">
                    <a href="{{ route('admin.barang.edit', $b->id) }}" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">✏️ Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
