<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $penjualanHariIni = Transaction::whereDate('created_at', today())->sum('total');
        $jumlahTransaksiHariIni = Transaction::whereDate('created_at', today())->count();
        $nilaiStok = Product::all()->sum(fn (Product $p) => $p->stok * $p->harga_modal);
        $stokMenipis = Product::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get();
        $transaksiTerakhir = Transaction::with('items.product')->latest()->take(5)->get();

        return view('dashboard', compact(
            'penjualanHariIni',
            'jumlahTransaksiHariIni',
            'nilaiStok',
            'stokMenipis',
            'transaksiTerakhir'
        ));
    }
}
