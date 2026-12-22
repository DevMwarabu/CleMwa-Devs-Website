<x-layouts.app>
    <x-slot name="title">About Us - CleMwa Developers</x-slot>
    <x-slot name="meta_description">{{ Str::limit(strip_tags($settings->overview ?? 'CleMwa Developers is a Kenyan software studio building websites, mobile apps and business systems.'), 160) }}</x-slot>

    @php
        $src = fn ($path) => $path ? (Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::url($path)) : null;
        $plain = fn ($html) => trim(strip_tags((string) $html), " \t\n\r\0\x0B\"“”");
    @endphp

    <x-ui.page-header eyebrow="About" title="A small studio that ships"
        :subtitle="$settings->hero_description ?? 'We design, build and support software for businesses across Kenya and beyond.'" />

    {{-- Story --}}
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-slate-200 p-6 md:p-8" data-reveal>
                <h2 class="text-sm font-medium text-slate-500">Who we are</h2>
                <div class="mt-3 space-y-3 text-sm leading-relaxed text-slate-700 [&_p]:m-0">{!! $settings->overview ?? '<p>A Kenyan software studio building websites, mobile apps and business systems.</p>' !!}</div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-6 md:p-8" data-reveal style="--i: 1">
                <h2 class="text-sm font-medium text-slate-500">How it started</h2>
                <div class="mt-3 space-y-3 text-sm leading-relaxed text-slate-700 [&_p]:m-0">{!! $settings->our_story ?? '<p>We started small and grew by shipping software people use every day.</p>' !!}</div>
            </div>
            @if($settings->mission || $settings->vision)
            <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4">
                @foreach(array_filter(['Mission' => $plain($settings->mission), 'Vision' => $plain($settings->vision)]) as $label => $text)
                <div class="rounded-2xl bg-slate-50 p-6 md:p-8" data-reveal style="--i: {{ $loop->index + 2 }}">
                    <h2 class="text-sm font-medium text-slate-500">{{ $label }}</h2>
                    <p class="mt-3 text-base md:text-lg font-medium tracking-tight leading-snug text-slate-900">{{ $text }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    {{-- Values --}}
    @if($coreValues->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.section-head title="How we work" />
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($coreValues as $value)
                <div class="rounded-2xl border border-slate-200 p-5" data-reveal style="--i: {{ $loop->index % 4 }}">
                    <span class="text-xs tabular-nums text-slate-400">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-3 text-sm font-semibold text-slate-900">{{ $value->title }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $value->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Team --}}
    @if($teamMembers->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6" data-reveal><h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900">The team</h2></div>
            <div class="flex flex-wrap justify-center gap-4">
                @foreach($teamMembers as $member)
                <div class="group w-[calc(50%-0.5rem)] sm:w-[260px] text-center" data-reveal style="--i: {{ $loop->index % 4 }}">
                    <div class="aspect-[4/5] overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                        @if($member->photo_url)
                        <img src="{{ $src($member->photo_url) }}" alt="{{ $member->name }}" class="h-full w-full object-cover grayscale transition-all duration-500 group-hover:grayscale-0 group-hover:scale-[1.03]" loading="lazy">
                        @else
                        <div class="grid h-full place-items-center text-2xl font-semibold text-slate-300">{{ Str::upper(Str::substr($member->name, 0, 1)) }}</div>
                        @endif
                    </div>
                    <h3 class="mt-3 text-sm font-semibold text-slate-900">{{ $member->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $member->position }}</p>
                    @php $socials = collect($member->social_links ?? [])->filter(fn ($l) => !empty($l['url'])); @endphp
                    @if($socials->isNotEmpty())
                    <ul class="mt-3 flex justify-center gap-1.5">
                        @foreach($socials as $link)
                        <li>
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on {{ $link['platform'] ?? 'social' }}" title="{{ $link['platform'] ?? '' }}"
                               class="grid h-8 w-8 place-items-center rounded-full border border-slate-200 text-slate-500 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-900 hover:bg-slate-900 hover:text-white">
                                <x-ui.social-icon :platform="$link['platform'] ?? ''" :url="$link['url']" />
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Milestones --}}
    @if($timelineEvents->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.section-head title="Milestones" />
            <ol class="divide-y divide-slate-100 border-y border-slate-100">
                @foreach($timelineEvents as $event)
                <li class="grid sm:grid-cols-[120px_1fr] gap-1 sm:gap-6 py-4" data-reveal style="--i: {{ $loop->index % 4 }}">
                    <span class="text-xs tabular-nums text-slate-400 pt-0.5">{{ $event->date }}</span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">{{ $event->title }}</h3>
                        @if($event->description)<p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $event->description }}</p>@endif
                    </div>
                </li>
                @endforeach
            </ol>
        </div>
    </section>
    @endif

    <x-ui.cta :title="$settings->cta_heading ?? 'Let\'s build something together'" text="Tell us what you need and we'll take it from there." label="Start a project" />
</x-layouts.app>
