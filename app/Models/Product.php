<?php

namespace App\Models;

use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes, AuditWithUser;

    protected $fillable = [
        'nama_produk',
        'kode_produk',
        'kategori',
        'deskripsi',
        'satuan',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'product_locations', 'product_id', 'location_id')
            ->withPivot('stok');
    }


    public function scopeSearchByNameAndCode(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where('nama_produk', 'like', "%{$search}%")
                ->orWhere('kode_produk', 'like', "%{$search}%");
        });
    }

    public function scopeFilterByKategori(Builder $query, ?string $kategori)
    {
        return $query->when(
            $kategori,
            fn($q) =>
            $q->where('kategori', $kategori)
        );
    }

    public function scopeFilterByStatus(Builder $query, ?string $status)
    {
        return $query->when(
            $status,
            fn($q) =>
            $q->where('status', $status)
        );
    }

    public function scopeOrderByParam(Builder $query, ?string $orderBy): Builder
    {
        if ($orderBy) {
            [$column, $direction] = explode(':', $orderBy . ':asc');
            $direction = Str::lower($direction) === 'desc' ? 'desc' : 'asc';
            $allowedColumns = ['nama_produk', 'kode_produk', 'kategori', 'deskripsi', 'status', 'created_at'];
            if (in_array($column, $allowedColumns, true)) {
                return $query->orderBy($column, $direction);
            }
        }

        return $query->orderBy('created_at', 'desc');
    }
}
