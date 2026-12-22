<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlagshipProduct extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_live' => 'boolean',
        'links' => 'array',
        'platforms' => 'array',
    ];

    /** Live first, then in the portfolio's order (products linked to a project follow its position). */
    public static function ordered(): \Illuminate\Support\Collection
    {
        $rank = Project::whereNotNull('slug')->where('delay', '>', 0)->pluck('delay', 'slug');

        return static::latest()->get()
            ->sortBy(fn ($p) => [$p->is_live ? 0 : 1, $rank[basename((string) $p->details_link)] ?? 999])
            ->values();
    }
}
