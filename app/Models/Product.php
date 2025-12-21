<?php

namespace App\Models;

use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes, AuditWithUser;

    protected $fillable = [
        'nama_produk',
        'kode_produk',
        'kode_produk',
        'kategori',
        'satuan',
        'status',
    ];
}
