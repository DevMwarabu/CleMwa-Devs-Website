<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'is_approved' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'rating' => 'integer',
        'delay' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** Only reviews cleared for the public site. */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    /** Shape used by the public testimonial globe. */
    public function toGlobeItem(): array
    {
        $image = $this->client_image_url;

        return [
            'id' => $this->id,
            'quote' => $this->quote,
            'name' => $this->client_name,
            'role' => $this->client_role,
            'company' => $this->company,
            'city' => $this->city ?: 'Nairobi',
            'country' => $this->country ?: 'KE',
            'lat' => $this->latitude ?? -1.2921,
            'lng' => $this->longitude ?? 36.8219,
            'image' => $image ? (Str::startsWith($image, ['http', '/']) ? $image : Storage::url($image)) : '',
            'rating' => $this->rating,
            'project' => $this->project && $this->project->slug ? [
                'title' => $this->project->title,
                'url' => '/projects/'.$this->project->slug,
            ] : null,
        ];
    }
}
