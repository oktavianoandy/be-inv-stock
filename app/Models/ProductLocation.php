<?php

namespace App\Models;

use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductLocation extends Model
{
    use SoftDeletes, AuditWithUser;

    protected $fillable = [
        'product_id',
        'location_id',
        'stok',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function scopeFilterByLokasi(Builder $query, ?string $lokasi)
    {
        return $query->when(
            $lokasi,
            fn($q) =>
            $q->where('location_Id', $lokasi)
        );
    }

    public function scopeFilterByProduk(Builder $query, ?string $produk)
    {
        return $query->when(
            $produk,
            fn($q) =>
            $q->where('product_id', $produk)
        );
    }
}
