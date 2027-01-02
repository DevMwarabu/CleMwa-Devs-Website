<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PersonalDocument extends Model
{
    use HasUuids;

    /** Largest content accepted, in bytes of JSON. */
    public const MAX_BYTES = 500_000;

    protected $fillable = ['user_id', 'slug', 'position', 'version', 'content'];

    protected $hidden = ['user_id'];

    protected $casts = [
        'content' => 'encrypted:array',
        'position' => 'integer',
        'version' => 'integer',
    ];
}
