<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'sku', 'kategori', 'satuan',
        'harga_jual', 'harga_modal', 'stok', 'stok_minimum',
    ];

    protected $casts = [
        'harga_jual' => 'integer',
        'harga_modal' => 'integer',
        'stok' => 'integer',
        'stok_minimum' => 'integer',
    ];

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getStokMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function getNilaiStokAttribute(): int
    {
        return $this->stok * $this->harga_modal;
    }
}
