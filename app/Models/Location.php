<?php

namespace App\Models;

use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use SoftDeletes, AuditWithUser;

    protected $fillable = [
        'nama_lokasi',
        'kode_lokasi',
        'keterangan',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
}
