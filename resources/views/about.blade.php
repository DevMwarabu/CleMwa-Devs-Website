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

    {{-- Team: photo beside the details, two cards across the page --}}
    @if($teamMembers->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.section-head title="The team" />
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach($teamMembers as $member)
                @php
                    $socials = collect($member->social_links ?? [])->filter(fn ($l) => !empty($l['url']));
                    // The tag that floats over the photo on hover: where this person is most at home.
                    // Every hover says something else (app.js). At most 20 letters each, or it is wider than the photo.
                    [$main, $words] = [
                        'Mwarabu' => ['github', [
                            'Read my code', 'Peek at my repos', 'Commits tell all', 'Fork me', 'Star my repos',
                            'Backend to frontend', 'I ship. Come see', 'git clone me', 'See what I build', 'Code lives here',
                            'Open the repo', 'Bugs fear me', 'Push. Pull. Repeat', 'Full stack, for real', 'Fresh commits here',
                            'Merge with me', 'Steal my ideas', 'No bugs. Mostly', 'Come see the source', 'Follow my commits',
                        ]],
                        'Clement' => ['instagram', [
                            'See my designs', 'Pixels, but perfect', 'Come say hi', 'Follow the pixels', 'Slide into my grid',
                            'Designed by me', 'Frontend, with flair', 'Tap for the good UI', 'See it on Insta', 'Colour is my code',
                            'Eyes up here', 'Made in Figma', 'Pretty and it works', 'Follow for the UI', 'Catch me on Insta',
                            'Good looks, clean UI', 'Double tap this', 'I make it pop', 'Every pixel counts', 'Meet the designer',
                        ]],
                    ][$member->name] ?? ['', ['Say hi']];
                    $tag = $socials->first(fn ($l) => $main !== '' && str_contains(strtolower(($l['platform'] ?? '').' '.$l['url']), $main)) ?? $socials->first();
                @endphp
                <article data-tag-card class="group grid sm:grid-cols-[42%_1fr] overflow-hidden rounded-2xl border border-slate-200 bg-white transition-colors duration-300 hover:border-slate-300" data-reveal style="--i: {{ $loop->index % 2 }}">
                    <div class="relative aspect-[5/4] sm:aspect-auto sm:min-h-[320px] overflow-hidden bg-slate-100">
                        @if($member->photo_url)
                        <img src="{{ $src($member->photo_url) }}" alt="{{ $member->name }}" class="absolute inset-x-0 bottom-0 h-[88%] w-full origin-bottom object-cover object-top mix-blend-multiply grayscale transition-all duration-500 group-hover:grayscale-0 group-hover:scale-[1.03]" loading="lazy">
                        @else
                        <div class="grid h-full place-items-center text-3xl font-semibold text-slate-300">{{ Str::upper(Str::substr($member->name, 0, 1)) }}</div>
                        @endif
                        @if($tag)
                        <a href="{{ $tag['url'] }}" target="_blank" rel="noopener noreferrer" data-tag data-words="{{ json_encode($words) }}" class="photo-tag" tabindex="-1" aria-hidden="true">{{-- the same link is in the list below --}}
                            <span class="photo-tag-body"><x-ui.social-icon :platform="$tag['platform'] ?? ''" :url="$tag['url']" /><span data-tag-words>{{ $words[0] }}</span></span>
                        </a>
                        @endif
                    </div>
                    <div class="flex min-w-0 flex-col p-4 sm:p-7">
                        <h3 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">{{ $member->name }}</h3>
                        <p class="mt-1 text-xs sm:text-sm text-slate-500">{{ $member->position }}</p>
                        @if($member->biography)
                        <p class="mt-4 hidden sm:block text-sm leading-relaxed text-slate-600">{{ $plain($member->biography) }}</p>
                        @endif
                        @if(!empty($member->expertise))
                        <ul class="mt-4 hidden sm:flex flex-wrap gap-1.5" aria-label="Skills">
                            @foreach($member->expertise as $skill)
                            <li class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600">{{ $skill }}</li>
                            @endforeach
                        </ul>
                        @endif
                        @if($socials->isNotEmpty())
                        <ul class="mt-auto flex flex-wrap gap-1.5 pt-4 sm:pt-5">
                            @foreach($socials as $link)
                            <li>
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on {{ $link['platform'] ?? 'social' }}" title="{{ $link['platform'] ?? '' }}"
                                   class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 text-slate-500 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-900 hover:bg-slate-900 hover:text-white">
                                    <x-ui.social-icon :platform="$link['platform'] ?? ''" :url="$link['url']" />
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </article>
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
