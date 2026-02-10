<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // isi field yang boleh diisi mass assignment
    protected $fillable = [
        'tanggal',
        'nama',
        'kode',
        'jumlah',
        'satuan',
        'kategori'
    ];
}
