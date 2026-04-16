<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // BARIS INI WAJIB ADA:
    // Memberitahu Laravel bahwa nama tabelnya 'transaksi', bukan 'transaksis'
    protected $table = 'transaksi'; 

    protected $fillable = [
        'tanggal',
        'keterangan',
        'jumlah',
        'jenis'
    ];
}