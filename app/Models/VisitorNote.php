<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class VisitorNote extends Model
{
    use HasUuids;

    public const COLORS = ['yellow', 'pink', 'mint', 'sky'];

    protected $fillable = ['day', 'text', 'color', 'name', 'ip_hash', 'approved_at'];

    protected $hidden = ['ip_hash'];

    protected $casts = [
        'day' => 'date:Y-m-d',
        'approved_at' => 'datetime',
    ];

    public function scopeApproved($query)
    {
        return $query->whereNotNull('approved_at');
    }
}
