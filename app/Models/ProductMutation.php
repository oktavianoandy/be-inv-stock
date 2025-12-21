<?php

namespace App\Models;

use App\Traits\AuditWithUser;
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
}
