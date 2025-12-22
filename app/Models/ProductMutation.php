<?php

namespace App\Models;

use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductMutation extends Model
{
    use SoftDeletes, AuditWithUser;

    protected $fillable = [
        'tanggal',
        'jenis_mutasi',
        'jumlah',
        'keterangan',
        'user_id',
        'product_location_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime:Y-m-d H:i:s',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productLocation()
    {
        return $this->belongsTo(ProductLocation::class);
    }

    public function scopeSearchByKeterangan(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where('product_mutations.keterangan', 'like', "%{$search}%");
        });
    }

    public function scopeFilterByJenisMutasi(Builder $query, ?string $jenisMutasi)
    {
        return $query->when(
            $jenisMutasi,
            fn($q) =>
            $q->where('jenis_mutasi', $jenisMutasi)
        );
    }

    public function scopeFilterByUser(Builder $query, ?string $user)
    {
        return $query->when(
            $user,
            fn($q) =>
            $q->where('user_id', $user)
        );
    }

    public function scopeFilterByProduct(Builder $query, ?string $product)
    {
        return $query->when(
            $product,
            fn($q) =>
            $q->where('products.id', $product)
        );
    }

    public function scopeFilterByLokasi(Builder $query, ?string $location)
    {
        return $query->when(
            $location,
            fn($q) =>
            $q->where('locations.id', $location)
        );
    }

    public function scopeFilterByRangeTanggal(Builder $query, ?string $startDate, ?string $endDate)
    {
        return $query->when(
            $startDate && $endDate,
            fn($q) =>

            $q->whereBetween('product_mutations.tanggal', [
                "$startDate 00:00:00",
                "$endDate ' 23:59:59",
            ])
        );
    }
}
