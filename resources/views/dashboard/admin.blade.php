@extends('layouts.app')

@section('title', 'Dashboard Admin')
    <!-- Navbar -->
<nav class="bg-cyan-500 p-4 flex justify-between items-center">
    <h1 class="text-white font-bold">Dashboard</h1>

    <form method="GET" class="flex" action="">
        <input type="text" name="search" placeholder="Cari barang..." value="{{ request('search') }}" class="rounded-l px-2 py-1 border-none focus:outline-none">
        <button type="submit" class="bg-white text-cyan-500 px-3 rounded-r font-semibold">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.dashboard') }}" class="ml-2 bg-white text-cyan-500 px-3 py-1 rounded font-semibold">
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
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-3">
    <!-- Judul -->
    <h2 class="text-2xl md:text-3xl font-extrabold text-cyan-700">
        Dashboard Admin
    </h2>

    <!-- Tombol aksi -->
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.barang.create') }}"
           class="flex items-center gap-2 bg-cyan-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:bg-cyan-600 transition duration-200">
            <span class="text-lg">➕</span> Tambah Barang
        </a>

        <a href="{{ route('admin.barang.export') }}"
           class="flex items-center gap-2 bg-cyan-500 text-white px-4 py-2 rounded-lg font-semibold shadow hover:bg-cyan-600 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8m0-8l-4 4m4-4l4 4M4 8h16M4 4h16"/>
            </svg>
            Export Excel
        </a>
    </div>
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
