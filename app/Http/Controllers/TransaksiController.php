<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\Transaksi; // Jangan lupa panggil Modelnya

class TransaksiController extends Controller
{
    public function index() {
        $data = Transaksi::all();
        $saldo = Transaksi::where('jenis', 'masuk')->sum('jumlah') - Transaksi::where('jenis', 'keluar')->sum('jumlah');
        return view('index', compact('data', 'saldo'));
    }

    public function create() {
        return view('create');
    }

    public function store(Request $request) {
        Transaksi::create($request->all());
        return redirect('/transaksi');
    }
}