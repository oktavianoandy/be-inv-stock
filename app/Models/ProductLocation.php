<?php

namespace App\Models;

use App\Traits\AuditWithUser;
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
}
