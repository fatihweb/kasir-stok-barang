<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with('items.product')->latest()->paginate(15);
        $movements = StockMovement::with('product')->latest()->take(30)->get();

        return view('riwayat.index', compact('transactions', 'movements'));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('items.product');

        return view('riwayat.show', compact('transaction'));
    }
}
