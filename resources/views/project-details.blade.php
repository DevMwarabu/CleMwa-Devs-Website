<x-layouts.app>
    <x-slot name="title">{{ $project->seo_title ?? $project->title . ' - CleMwa Developers Portfolio' }}</x-slot>
    <x-slot name="meta_description">{{ $project->seo_description ?? Str::limit(strip_tags($project->short_description ?? $project->description ?? ''), 160) }}</x-slot>

    @php
        $src = fn ($path) => $path ? (Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::url($path)) : null;
        $gallery = collect($project->gallery ?? [])->map(fn ($g) => is_array($g) ? ($g['url'] ?? $g['image'] ?? null) : $g)->filter()->values();
        $features = collect($project->features_delivered ?? [])->map(fn ($f) => is_array($f) ? ($f['feature'] ?? null) : $f)->filter()->values();
        $prose = 'text-slate-600 leading-relaxed [&_a]:text-slate-900 [&_a]:underline [&_strong]:text-slate-900 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mb-1.5 [&_p]:mb-4 [&_p:last-child]:mb-0';
    @endphp

    {{-- Header --}}
    <section class="pt-8 md:pt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="/portfolio" class="hero-fade inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-900 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6"/></svg>
                Portfolio
            </a>

            <div class="mt-8 flex flex-col md:flex-row md:items-end md:justify-between gap-8">
                <div class="flex items-start gap-5">
                    <div class="hero-fade h-16 w-16 md:h-20 md:w-20 shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        @if($project->image_url)
                        <img src="{{ $src($project->image_url) }}" alt="{{ $project->title }} logo" class="h-full w-full object-contain">
                        @else
                        <div class="flex h-full items-center justify-center text-lg font-semibold text-slate-400">{{ Str::upper(Str::substr($project->title, 0, 2)) }}</div>
                        @endif
                    </div>
                    <div class="hero-fade" style="--d: 120ms">
                        <div class="flex flex-wrap items-center gap-x-2 text-xs text-slate-500">
                            @if($project->project_type)<span>{{ $project->project_type }}</span>@endif
                            @if($project->project_type && $project->industry)<span class="text-slate-300">/</span>@endif
                            @if($project->industry)<span>{{ $project->industry }}</span>@endif
                            @if($project->status === 'ongoing')
                            <span class="ml-1 inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>In development</span>
                            @endif
                        </div>
                        <h1 class="mt-1.5 text-2xl md:text-3xl font-semibold tracking-tight text-slate-900">{{ $project->title }}</h1>
                        @if($project->subtitle || $project->short_description)
                        <p class="mt-3 max-w-xl text-base md:text-lg text-slate-500 leading-relaxed">{{ $project->subtitle ?? $project->short_description }}</p>
                        @endif
                    </div>
                </div>

                @if($project->live_url)
                @php $isStore = Str::contains($project->live_url, ['play.google', 'apps.apple']); @endphp
                <div class="hero-fade flex md:justify-end" style="--d: 240ms">
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-2 h-10 px-5 rounded-full bg-slate-900 text-sm font-medium text-white hover:bg-slate-700 transition-colors">
                        {{ $isStore ? 'Get the app' : 'Visit website' }}
                        <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Gallery --}}
    @if($gallery->isNotEmpty())
    <section class="mt-10 md:mt-14" x-data="{ open: null, shots: @js($gallery->map(fn ($g) => $src($g))->all()), step(e, by) { if (this.open === null || e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return; e.preventDefault(); this.open = Math.min(Math.max(this.open + by, 0), this.shots.length - 1) } }" @keydown.escape.window="open = null" @keydown.left.window="step($event, -1)" @keydown.right.window="step($event, 1)">
        @php
            // Group screenshots by device from their shape (or an explicit 'device' on the gallery item).
            $deviceOf = function ($g, $url) {
                if (is_array($g) && ! empty($g['device'])) return ucfirst($g['device']);
                $rel = parse_url($url, PHP_URL_PATH) ?? '';
                $path = public_path(ltrim($rel, '/'));
                $size = \Illuminate\Support\Str::startsWith($rel, '/images/') && is_file($path) ? @getimagesize($path) : null;
                if (! $size) return 'Web';
                [$w, $h] = $size; $r = $w / max($h, 1);
                return match (true) {
                    $w <= 500 && $r > 0.7 && $r < 1 => 'Watch',
                    $r < 0.62 || $r >= 1.9 => 'Mobile',
                    ($r >= 0.7 && $r <= 0.8) || ($r >= 1.2 && $r < 1.45) => 'Tablet',
                    default => 'Web',
                };
            };
            $rawGallery = collect($project->gallery ?? [])->filter(fn ($g) => is_array($g) ? ($g['url'] ?? $g['image'] ?? null) : $g)->values();
            $tabs = $rawGallery->map(fn ($g, $i) => ['i' => $i, 'url' => $src(is_array($g) ? ($g['url'] ?? $g['image']) : $g), 'device' => $deviceOf($g, $src(is_array($g) ? ($g['url'] ?? $g['image']) : $g))])
                ->groupBy('device');
            $heights = ['Mobile' => 'h-[320px] md:h-[400px]', 'Watch' => 'h-[200px] md:h-[240px]', 'Tablet' => 'h-[260px] md:h-[340px]', 'Web' => 'h-[230px] md:h-[330px]'];
        @endphp
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ tab: @js($tabs->keys()->first()), scroll(dir) { const el = $refs['strip_' + this.tab]; el && el.scrollBy({ left: dir * el.clientWidth * 0.8, behavior: 'smooth' }) } }">
            <div class="mb-4 flex items-center justify-between gap-3">
                @if($tabs->count() > 1)
                <div class="inline-flex rounded-full border border-slate-200 bg-slate-50 p-1">
                    @foreach($tabs as $device => $items)
                    <button type="button" @click="tab = @js($device)" :class="tab === @js($device) ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-900'" class="h-8 rounded-full px-4 text-sm transition-colors">
                        {{ $device }} <span class="ml-1 text-xs text-slate-400 tabular-nums">{{ $items->count() }}</span>
                    </button>
                    @endforeach
                </div>
                @else
                <span class="text-sm text-slate-500">{{ $tabs->keys()->first() }} &middot; {{ $rawGallery->count() }} screens</span>
                @endif
                <div class="hidden sm:flex gap-2">
                    <button type="button" @click="scroll(-1)" class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors" aria-label="Previous screens">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button type="button" @click="scroll(1)" class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors" aria-label="Next screens">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            </div>

            @foreach($tabs as $device => $items)
            <div x-ref="strip_{{ $device }}" x-show="tab === @js($device)" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" @if(! $loop->first) style="display: none;" @endif class="no-scrollbar flex gap-3 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-1">
                @foreach($items as $shot)
                <button type="button" @click="open = {{ $shot['i'] }}" class="group snap-start shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-900">
                    <img src="{{ $shot['url'] }}" alt="{{ $project->title }} {{ strtolower($device) }} screen {{ $loop->iteration }}" class="{{ $heights[$device] ?? $heights['Web'] }} w-auto max-w-none transition-transform duration-700 ease-out group-hover:scale-[1.02]" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}">
                </button>
                @endforeach
            </div>
            @endforeach
        </div>

        {{-- Lightbox --}}
        <div x-show="open !== null" x-transition.opacity.duration.300ms style="display: none;" class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/90 p-4" @click.self="open = null">
            <button type="button" @click="open = null" class="absolute right-4 top-4 grid h-10 w-10 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Close">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
            <button type="button" x-show="open > 0" @click="open--" class="absolute left-4 grid h-10 w-10 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Previous">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
            </button>
            <img :src="open !== null ? shots[open] : ''" alt="" class="max-h-[88vh] max-w-full rounded-2xl object-contain">
            <button type="button" x-show="open < shots.length - 1" @click="open++" class="absolute right-4 grid h-10 w-10 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Next">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>
    </section>
    @endif

    {{-- Platforms --}}
    <section class="mt-10 md:mt-12">
        <x-ui.platform-links class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" :platforms="$project->platforms" :links="$project->links" :upcoming="$project->status === 'ongoing' || empty($project->links)" />
    </section>

    {{-- Body --}}
    <section class="pt-12 pb-16 md:pb-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-3 gap-12 lg:gap-10">
            <div class="lg:col-span-2 space-y-14">
                @if($project->description)
                <div data-reveal>
                    <h2 class="text-sm font-medium text-slate-900 mb-4">Overview</h2>
                    <div class="text-base md:text-lg {{ $prose }}">{!! $project->description !!}</div>
                </div>
                @endif

                @if($project->challenge || $project->solution)
                <div class="grid sm:grid-cols-2 gap-3">
                    @if($project->challenge)
                    <div class="rounded-2xl border border-slate-200 p-6" data-reveal>
                        <h2 class="text-sm font-medium text-slate-900 mb-3">The challenge</h2>
                        <div class="text-sm {{ $prose }}">{!! $project->challenge !!}</div>
                    </div>
                    @endif
                    @if($project->solution)
                    <div class="rounded-2xl bg-slate-50 p-6" data-reveal style="--i: 1">
                        <h2 class="text-sm font-medium text-slate-900 mb-3">What we built</h2>
                        <div class="text-sm {{ $prose }}">{!! $project->solution !!}</div>
                    </div>
                    @endif
                </div>
                @endif

                @if($features->isNotEmpty())
                <div data-reveal>
                    <h2 class="text-sm font-medium text-slate-900 mb-4">Features</h2>
                    <ul class="grid sm:grid-cols-2 gap-x-8 gap-y-3">
                        @foreach($features as $feature)
                        <li class="flex items-start gap-3 text-sm text-slate-600">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-900 text-white">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if($project->results)
                <div data-reveal>
                    <h2 class="text-sm font-medium text-slate-900 mb-4">Outcome</h2>
                    <div class="{{ $prose }}">{!! $project->results !!}</div>
                </div>
                @endif
            </div>

            <aside class="space-y-3 lg:sticky lg:top-24 self-start" data-reveal>
                <dl class="rounded-2xl border border-slate-200 divide-y divide-slate-100 text-sm">
                    @foreach(array_filter([
                        'Client' => $project->client_name,
                        'Industry' => $project->industry,
                        'Type' => $project->project_type,
                        'Year' => $project->completion_year,
                        'Revamped' => $project->revamp_year,
                    ]) as $label => $value)
                    <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="font-medium text-slate-900 text-right">{{ $value }}</dd>
                    </div>
                    @endforeach
                </dl>

                @if($project->technologies && count($project->technologies) > 0)
                <div class="rounded-2xl border border-slate-200 p-5">
                    <h3 class="text-sm text-slate-500 mb-3">Built with</h3>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($project->technologies as $tech)
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($project->stats && count($project->stats) > 0)
                <div class="rounded-2xl border border-slate-200 p-5 grid grid-cols-2 gap-4">
                    @foreach($project->stats as $stat)
                    <div>
                        <div class="text-xl font-semibold tracking-tight text-slate-900 tabular-nums" data-count="{{ $stat['value'] ?? '' }}">{{ $stat['value'] ?? '' }}</div>
                        <div class="text-xs text-slate-500">{{ $stat['label'] ?? '' }}</div>
                    </div>
                    @endforeach
                </div>
                @endif

                @php
                    $review = $project->testimonials()->approved()->orderBy('delay')->first();
                    $quote = $review?->quote ?? $project->testimonial_quote;
                    $photo = $review ? $review->client_image_url : $project->testimonial_photo_url;
                    $who = $review?->client_name ?? $project->testimonial_name;
                    $what = $review
                        ? collect([$review->client_role, $review->company])->filter()->implode(', ')
                        : collect([$project->testimonial_role, $project->testimonial_company])->filter()->implode(', ');
                @endphp
                @if($quote)
                <figure class="rounded-2xl bg-slate-50 p-5">
                    <blockquote class="text-sm text-slate-700 leading-relaxed">&ldquo;{{ $quote }}&rdquo;</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3 text-xs">
                        @if($photo)
                        <img src="{{ $src($photo) }}" alt="" class="h-8 w-8 rounded-full object-contain bg-white p-0.5 ring-1 ring-slate-200">
                        @endif
                        <div>
                            <div class="font-medium text-slate-900">{{ $who }}</div>
                            <div class="text-slate-500">{{ $what }}</div>
                        </div>
                    </figcaption>
                </figure>
                @endif
            </aside>
        </div>
    </section>

    {{-- Related --}}
    @if($relatedProjects->count() > 0)
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 mb-6" data-reveal>More work</h2>
            <div class="grid sm:grid-cols-3 gap-3">
                @foreach($relatedProjects as $related)
                <a href="/projects/{{ $related->slug }}" data-reveal style="--i: {{ $loop->index }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 p-3 pr-5 transition-all duration-300 hover:border-slate-300 hover:shadow-[0_12px_30px_-18px_rgba(15,23,42,0.3)]">
                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-slate-100 bg-white">
                        @if($related->image_url)
                        <img src="{{ $src($related->image_url) }}" alt="" class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-110" loading="lazy">
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-medium text-slate-900 truncate">{{ $related->title }}</h3>
                        <p class="text-xs text-slate-500 truncate">{{ $related->short_description ?? $related->project_type }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section class="pb-20 md:pb-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 rounded-2xl bg-slate-900 px-6 py-7 md:px-8">
                <div>
                    <h2 class="text-lg md:text-xl font-semibold tracking-tight text-white">Want something like this?</h2>
                    <p class="mt-1 text-sm text-slate-400">Tell us about your idea and we'll take it from there.</p>
                </div>
                <a href="/quote" class="inline-flex shrink-0 items-center h-10 px-5 rounded-full bg-white text-slate-900 text-sm font-medium hover:bg-slate-100 transition-colors">Start a project</a>
            </div>
        </div>
    </section>
</x-layouts.app>
