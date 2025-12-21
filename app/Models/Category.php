<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'kode_kategori',
    ];

    public function scopeSearchByNameAndCode(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where('nama_kategori', 'like', "%{$search}%")
                ->orWhere('kode_kategori', 'like', "%{$search}%");
        });
    }
}
