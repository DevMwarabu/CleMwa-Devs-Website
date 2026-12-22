<x-layouts.app>
    <x-slot name="title">Apps &amp; Solutions - CleMwa Developers</x-slot>
    <x-slot name="meta_description">Apps and systems built by CleMwa Developers for web, mobile and desktop.</x-slot>

    @php
        $src = fn ($path) => $path ? (Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::url($path)) : null;
        $status = $solutions->map(fn ($s) => $s->is_live ? 'Available' : 'Coming soon');
        $tagline = fn ($s) => Str::of($s->description ?? '')->explode("\n")->map(fn ($l) => trim($l))->filter()->first();
        $isInternal = fn ($link) => $link && Str::startsWith($link, '/');
    @endphp

    <x-ui.page-header eyebrow="Apps & Solutions" title="Apps we build and run"
        subtitle="Our own products, live on the web, the App Store, Google Play and the desktop." />

    <section class="pb-16 md:pb-20" x-data="pagedList(@js($status->values()), 12)">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-24" x-ref="top">
            @if($solutions->isNotEmpty())
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6" data-reveal>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['all' => 'All', 'Available' => 'Available', 'Coming soon' => 'Coming soon'] as $key => $label)
                    <button type="button" @click="setFilter(@js($key))" :class="filter === @js($key) ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">{{ $label }}</button>
                    @endforeach
                </div>
                <span class="text-xs text-slate-400 tabular-nums"><span x-text="matches.length">{{ $solutions->count() }}</span> apps</span>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($solutions as $solution)
                @php
                    $details = $isInternal($solution->details_link) ? $solution->details_link : null;
                    $visit = $solution->demo_link ?: (! $details ? $solution->details_link : null);
                @endphp
                <article x-show="show({{ $loop->index }})"
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                     @if($loop->index >= 12) x-cloak @endif
                     class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-[0_16px_40px_-24px_rgba(15,23,42,0.35)]">
                    <div class="flex flex-1 flex-col gap-4 p-5">
                    <div class="flex items-start gap-4">
                        <span class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-[22%] border border-slate-200 bg-white transition-transform duration-300 group-hover:scale-105">
                            @if($solution->image_url)
                            <img src="{{ $src($solution->image_url) }}" alt="{{ $solution->title }}" class="h-full w-full object-contain" loading="lazy">
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <h2 class="truncate text-sm font-semibold text-slate-900">
                                    @if($details)<a href="{{ $details }}" class="after:absolute after:inset-0">{{ $solution->title }}</a>@else{{ $solution->title }}@endif
                                </h2>
                            </div>
                            <p class="mt-0.5 inline-flex items-center gap-1.5 text-[11px] text-slate-500">
                                <span class="h-1.5 w-1.5 rounded-full {{ $solution->is_live ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                                {{ $solution->is_live ? 'Available' : 'Coming soon' }}
                            </p>
                            @if($tagline($solution))
                            <p class="mt-2 text-xs leading-relaxed text-slate-500 line-clamp-2">{{ $tagline($solution) }}</p>
                            @endif
                        </div>
                    </div>

                    <x-ui.platforms :platforms="$solution->platforms" size="xs" />

                    <div class="relative z-10 mt-auto flex items-center gap-2 pt-1">
                        @if($details)
                        <a href="{{ $details }}" class="group/btn inline-flex items-center gap-1.5 h-8 px-3.5 rounded-full bg-slate-900 text-white text-xs font-medium hover:bg-slate-700 transition-colors">Details <x-ui.arrow class="w-3 h-3 transition-transform duration-300 group-hover/btn:translate-x-0.5" /></a>
                        @endif
                        @if($visit)
                        <a href="{{ $visit }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 h-8 px-3.5 rounded-full border border-slate-200 text-xs font-medium text-slate-700 hover:border-slate-300 hover:text-slate-900 transition-colors">
                            Visit
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                        </a>
                        @elseif(! $solution->is_live)
                        <a href="/contact" class="inline-flex items-center h-8 px-3.5 rounded-full border border-slate-200 text-xs font-medium text-slate-700 hover:border-slate-300 hover:text-slate-900 transition-colors">Ask about it</a>
                        @endif
                    </div>
                    </div>
                </article>
                @endforeach
            </div>

            <x-ui.pager />
            @else
            <p class="text-sm text-slate-500">New apps are on the way.</p>
            @endif
        </div>
    </section>

    <x-ui.cta title="Need an app like these?" text="We build and run software for teams across Kenya and beyond." label="Start a project" />
</x-layouts.app>
