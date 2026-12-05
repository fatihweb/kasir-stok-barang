<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(Request $request): View
    {
        $q = (string) $request->query('q', '');
        $products = Product::when($q !== '', fn ($query) => $query->where('nama', 'like', '%'.$q.'%')->orWhere('sku', 'like', '%'.$q.'%'))
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('kasir.index', compact('products', 'q'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:tunai,qris,transfer,kartu',
            'bayar' => 'required|integer|min:0',
        ]);

        try {
            $transaction = DB::transaction(function () use ($validated) {
            $total = 0;
            $lines = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                if ($product->stok < $item['jumlah']) {
                    throw new \RuntimeException('Stok '.$product->nama.' tidak cukup (tersisa '.$product->stok.').');
                }
                $subtotal = $product->harga_jual * $item['jumlah'];
                $total += $subtotal;
                $lines[] = ['product' => $product, 'jumlah' => (int) $item['jumlah'], 'subtotal' => $subtotal];
            }

            $metode = $validated['metode_bayar'];
            $bayar = $metode === 'tunai' ? (int) $validated['bayar'] : $total;
            if ($metode === 'tunai' && $bayar < $total) {
                throw new \RuntimeException('Uang bayar kurang dari total belanja.');
            }

            $trx = Transaction::create([
                'invoice' => 'INV-'.now()->format('Ymd').'-'.str_pad((string) (Transaction::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT),
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $bayar - $total,
                'metode_bayar' => $metode,
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                $stokSebelum = $product->stok;
                $product->decrement('stok', $line['jumlah']);

                $trx->items()->create([
                    'product_id' => $product->id,
                    'harga' => $product->harga_jual,
                    'jumlah' => $line['jumlah'],
                    'subtotal' => $line['subtotal'],
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'tipe' => 'penjualan',
                    'jumlah' => -$line['jumlah'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSebelum - $line['jumlah'],
                    'catatan' => 'Penjualan '.$trx->invoice,
                ]);
            }

            return $trx;
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->withErrors(['bayar' => $e->getMessage()]);
        }

        return redirect()->route('riwayat.show', $transaction)
            ->with('success', 'Transaksi '.$transaction->invoice.' berhasil. Kembalian: Rp '.number_format($transaction->kembalian, 0, ',', '.'));
    }
}
