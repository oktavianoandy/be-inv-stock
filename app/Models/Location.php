<?php

namespace App\Models;

use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class Location extends Model
{
    use SoftDeletes, AuditWithUser;

    protected $fillable = [
        'nama_lokasi',
        'kode_lokasi',
        'keterangan',
        'alamat',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_locations',
            'location_id',
            'product_id'
        );
    }

    public function scopeSearchByNameAndCode(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where('nama_lokasi', 'like', "%{$search}%")
                ->orWhere('kode_lokasi', 'like', "%{$search}%");
        });
    }

    public function scopeSearchByNameCodeAndAlamat(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where('nama_lokasi', 'like', "%{$search}%")
                ->orWhere('kode_lokasi', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%");
        });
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
            $allowedColumns = ['nama_lokasi', 'kode_lokasi', 'keterangan', 'alamat', 'status', 'created_at'];
            if (in_array($column, $allowedColumns, true)) {
                return $query->orderBy($column, $direction);
            }
        }

        return $query->orderBy('created_at', 'desc');
    }
}
