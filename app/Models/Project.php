<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'tags' => 'array',
        'requires_quote' => 'boolean',
        'gallery' => 'array',
        'technologies' => 'array',
        'features_delivered' => 'array',
        'stats' => 'array',
        'is_featured' => 'boolean',
        'completion_date' => 'date',
        'links' => 'array',
        'platforms' => 'array',
        'show_on_site' => 'boolean',
        'show_on_portfolio' => 'boolean',
        'portfolio_featured' => 'boolean',
        'portfolio_order' => 'integer',
    ];

    /** Projects shown on clemwadevelopers.com. */
    public function scopeOnSite($query)
    {
        return $query->where('show_on_site', true);
    }

    /** Projects shown on the personal portfolio, in its own order. */
    public function scopeOnPortfolio($query)
    {
        return $query->where('show_on_portfolio', true)
            ->orderByRaw('CASE WHEN portfolio_order > 0 THEN 0 ELSE 1 END')
            ->orderBy('portfolio_order')
            ->orderByDesc('completion_year');
    }

    /** The shape the portfolio site reads from /api/portfolio/projects. */
    public function toPortfolioItem(): array
    {
        $abs = function (?string $url): ?string {
            if (! $url) {
                return null;
            }
            if (preg_match('#^https?://#', $url)) {
                return $url;
            }

            return url(str_starts_with($url, '/') ? $url : Storage::url($url));
        };

        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'summary' => $this->short_description ?: $this->subtitle,
            'description' => $this->description,
            'challenge' => $this->challenge,
            'solution' => $this->solution,
            'type' => $this->project_type,
            'industry' => $this->industry,
            'year' => $this->completion_year,
            'revamped' => $this->revamp_year ?: null,
            'status' => $this->status === 'ongoing' ? 'ongoing' : 'live',
            'client' => $this->client_name,
            'platforms' => $this->platforms ?? [],
            'links' => $this->links ?? [],
            'stack' => $this->technologies ?? [],
            'features' => $this->features_delivered ?? [],
            'logo' => $abs($this->image_url ?: $this->client_logo_url),
            'shots' => collect($this->gallery ?? [])->map($abs)->filter()->values()->all(),
            'featured' => $this->portfolio_featured,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }
}
