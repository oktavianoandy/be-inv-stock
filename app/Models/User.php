<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\AuditWithUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, AuditWithUser;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeSearchByNameAndEmail(Builder $query, ?string $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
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
            $allowedColumns = ['nama', 'email', 'status', 'created_at'];
            if (in_array($column, $allowedColumns, true)) {
                return $query->orderBy($column, $direction);
            }
        }

        return $query->orderBy('created_at', 'desc');
    }
}
