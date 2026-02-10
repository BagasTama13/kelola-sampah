<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Models\Barang;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// DEFAULT ROUTE → LOGIN
Route::get('/', fn() => redirect()->route('login'));

// LOGIN & LOGOUT
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ROUTE DENGAN AUTHENTIKASI
Route::middleware('auth')->group(function () {

    // ==========================
    // DASHBOARD ADMIN
    // ==========================
    Route::prefix('admin')->name('admin.')->group(function () {

        // Dashboard admin + list barang
        Route::get('/', function () {
            if (auth()->user()->role !== 'admin') abort(403);

            $query = Barang::query();
            if ($search = request('search')) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%");
            }

            $barangs = $query->orderBy('kode')->get();

            return view('dashboard.admin', compact('barangs'));
        })->name('dashboard');

        // Tambah barang
        Route::get('/barang/create', fn() => view('dashboard.barang_create'))->name('barang.create');
        Route::post('/barang/store', [AdminController::class, 'store'])->name('barang.store');

        // Edit barang
        Route::get('/barang/edit/{id}', fn($id) => view('dashboard.barang_edit', [
            'barang' => Barang::findOrFail($id)
        ]))->name('barang.edit');
        Route::post('/barang/update/{id}', [AdminController::class, 'update'])->name('barang.update');

        // Export barang ke CSV/Excel
        Route::get('/barang/export', function () {
            if (auth()->user()->role !== 'admin') abort(403);

            $barangs = Barang::all();
            $filename = "data_barang_" . date('Y-m-d_H-i-s') . ".csv";

            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename={$filename}",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $columns = ['Tanggal', 'Nama', 'Kode', 'Jumlah', 'Satuan', 'Kategori'];

            $callback = function () use ($barangs, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);

                foreach ($barangs as $barang) {
                    fputcsv($file, [
                        $barang->tanggal,
                        $barang->nama,
                        $barang->kode,
                        $barang->jumlah,
                        $barang->satuan,
                        $barang->kategori,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        })->name('barang.export');

    });

    // ==========================
    // DASHBOARD USER
    // ==========================
    Route::prefix('user')->name('user.')->group(function () {
        // Dashboard user + search
        Route::get('/', function () {
            if (auth()->user()->role !== 'user') abort(403);

            $query = Barang::query();
            if ($search = request('search')) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%");
            }

            $barangs = $query->orderBy('kode')->get();
            return view('dashboard.user', compact('barangs'));
        })->name('dashboard');

        Route::get('/barang/create', fn() => view('dashboard.barang_create'))->name('barang.create');
        Route::post('/barang/store', [UserController::class, 'store'])->name('barang.store');

        Route::get('/barang/edit/{id}', fn($id) => view('dashboard.barang_edit', [
            'barang' => Barang::findOrFail($id)
        ]))->name('barang.edit');
        Route::post('/barang/update/{id}', [UserController::class, 'update'])->name('barang.update');
    });

    // ==========================
    // DASHBOARD PETUGAS
    // ==========================
    Route::prefix('petugas')->name('petugas.')->group(function () {
        // Dashboard petugas + search
        Route::get('/', function () {
            if (auth()->user()->role !== 'petugas') abort(403);

            $query = Barang::query();
            if ($search = request('search')) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%");
            }

            $barangs = $query->orderBy('kode')->get();
            return view('dashboard.petugas', compact('barangs'));
        })->name('dashboard');

        // Petugas hanya bisa edit
        Route::get('/barang/edit/{id}', fn($id) => view('dashboard.barang_edit', [
            'barang' => Barang::findOrFail($id)
        ]))->name('barang.edit');
        Route::post('/barang/update/{id}', [UserController::class, 'update'])->name('barang.update');
    });

});
