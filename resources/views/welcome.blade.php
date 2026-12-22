<x-layouts.app>
    @php
        $src = fn ($path) => $path ? (Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::url($path)) : null;
        $avatars = $testimonials->filter(fn ($t) => $t->client_image_url)->take(4);
        $apps = $products->filter(fn ($p) => $p->image_url)->take(8);
        $stats = $statistics->unique('label')->take(4);
        $headline = ['Software', 'that', 'works', 'as', 'hard', 'as', 'you', 'do.'];
        $productLink = fn ($p) => $p->details_link && Str::startsWith($p->details_link, '/') ? $p->details_link : '/apps-solutions';
        $arrow = '<svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>';
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>

        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 pt-8 md:pt-14 text-center">
            @if($avatars->isNotEmpty())
            <div class="hero-fade inline-flex items-center gap-2.5 rounded-full border border-slate-200 bg-white/80 backdrop-blur py-1 pl-1 pr-3 mb-8">
                <div class="flex -space-x-1.5">
                    @foreach($avatars as $t)
                    <img src="{{ $src($t->client_image_url) }}" alt="{{ $t->client_name }}" class="h-6 w-6 rounded-full object-cover ring-2 ring-white bg-slate-100" loading="lazy">
                    @endforeach
                </div>
                <span class="text-xs text-slate-500">Trusted by the teams we build for</span>
            </div>
            @endif

            <h1 class="text-4xl md:text-5xl font-semibold tracking-tight text-slate-900 leading-[1.1]">
                @foreach($headline as $word)<span class="hero-word" style="--i: {{ $loop->index }}">{{ $word }}</span>{{ $loop->last ? '' : ' ' }}@endforeach
            </h1>
            <p class="hero-fade mt-5 text-base md:text-lg text-slate-500 max-w-xl mx-auto leading-relaxed" style="--d: 450ms">
                We design, build and support web platforms, mobile apps and business systems.
            </p>
            <div class="hero-fade mt-8 flex items-center justify-center gap-2" style="--d: 600ms">
                <a href="/quote" class="group inline-flex items-center gap-2 h-10 px-5 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-700 transition-colors">
                    Start a project {!! $arrow !!}
                </a>
                <a href="/portfolio" class="inline-flex items-center h-10 px-5 rounded-full text-sm font-medium text-slate-900 border border-slate-200 bg-white hover:bg-slate-50 transition-colors">
                    Our work
                </a>
            </div>
        </div>

        {{-- Showcase: our apps --}}
        @if($apps->isNotEmpty())
        <div class="hero-fade relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 md:mt-16" style="--d: 750ms">
            <div data-tilt class="rounded-[22px] border border-slate-200 bg-white p-1.5 shadow-[0_30px_80px_-40px_rgba(15,23,42,0.35)]">
                <div class="flex items-center gap-1.5 px-3 py-2.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                    <span class="ml-3 hidden sm:inline-flex h-5 items-center rounded-full bg-slate-100 px-3 text-[10px] text-slate-400">clemwadevelopers.com/apps</span>
                </div>
                <div class="rounded-2xl bg-slate-50 px-4 py-8 sm:px-10 sm:py-10">
                    <ul class="grid grid-cols-4 gap-x-4 gap-y-6 sm:gap-x-8">
                        @foreach($apps as $app)
                        <li class="hero-fade" style="--d: {{ 900 + $loop->index * 70 }}ms">
                            <a href="{{ $productLink($app) }}" class="group flex flex-col items-center gap-2">
                                <span class="grid aspect-square w-full max-w-[84px] place-items-center overflow-hidden rounded-[22%] border border-slate-200 bg-white transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-[0_14px_30px_-16px_rgba(15,23,42,0.45)]">
                                    <img src="{{ $src($app->image_url) }}" alt="{{ $app->title }}" class="h-full w-full object-contain">
                                </span>
                                <span class="max-w-full truncate text-[11px] sm:text-xs font-medium text-slate-600 group-hover:text-slate-900 transition-colors">{{ $app->title }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </section>

    {{-- Partner slider (only once there are enough names to scroll) --}}
    @if($partners->count() >= 3)
    <section class="mt-16 md:mt-20 border-y border-slate-100 py-6" data-reveal>
        <div class="relative overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_15%,black_85%,transparent)]">
            <div class="flex w-max animate-logos hover:[animation-play-state:paused]">
                @foreach(range(1, 2) as $loopIndex)
                <ul class="flex shrink-0 items-center gap-12 pr-12" @if($loopIndex === 2) aria-hidden="true" @endif>
                    @foreach($partners as $partner)
                    <li class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-colors duration-300">
                        @if($partner->logo_svg)
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">{!! $partner->logo_svg !!}</svg>
                        @endif
                        <span class="text-sm font-medium whitespace-nowrap">{{ $partner->name }}</span>
                    </li>
                    @endforeach
                </ul>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Services --}}
    @if($services->isNotEmpty())
    <section class="py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-baseline justify-between mb-6" data-reveal>
                <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900">What we do</h2>
                <a href="/services" class="text-sm text-slate-500 hover:text-slate-900 transition-colors">All services</a>
            </div>
            <div class="grid sm:grid-cols-3 gap-3">
                @foreach($services as $service)
                <a href="/services/{{ $service->slug }}" data-reveal style="--i: {{ $loop->index }}" class="group rounded-2xl border border-slate-200 p-5 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-[0_12px_30px_-18px_rgba(15,23,42,0.3)]">
                    <div class="flex items-center justify-between">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-700 transition-colors duration-300 group-hover:bg-slate-900 group-hover:text-white">
                            @if($service->icon_svg)
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $service->icon_svg !!}</svg>
                            @else
                            <span class="text-xs tabular-nums">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </span>
                        <span class="text-slate-300 group-hover:text-slate-900 transition-colors">{!! $arrow !!}</span>
                    </div>
                    <h3 class="mt-4 text-sm font-medium text-slate-900">{{ $service->title }}</h3>
                    @if($service->description)
                    <p class="mt-1.5 text-sm text-slate-500 leading-relaxed line-clamp-2">{{ $service->description }}</p>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Stats --}}
    @if($stats->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <dl class="grid {{ [1 => 'grid-cols-1', 2 => 'grid-cols-2', 3 => 'grid-cols-3', 4 => 'grid-cols-2 lg:grid-cols-4'][$stats->count()] }} gap-px rounded-2xl border border-slate-200 bg-slate-200 overflow-hidden" data-reveal>
                @foreach($stats as $stat)
                <div class="bg-white px-5 py-6">
                    <dt class="text-xs text-slate-500">{{ $stat->label }}</dt>
                    <dd class="mt-1 text-2xl md:text-3xl font-semibold tracking-tight text-slate-900 tabular-nums" data-count="{{ $stat->value }}">{{ $stat->value }}</dd>
                </div>
                @endforeach
            </dl>
        </div>
    </section>
    @endif

    {{-- Recent work: projects not already listed under "Our products" --}}
    @php
        $listedProducts = $products->take(5);
        $listedSlugs = $listedProducts->map(fn ($p) => Str::startsWith((string) $p->details_link, '/projects/') ? Str::after($p->details_link, '/projects/') : null)->filter();
        $recentWork = $projects->reject(fn ($p) => $listedSlugs->contains($p->slug))->take(3);
    @endphp
    @if($recentWork->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-ui.section-head title="Recent work" href="/portfolio" link="All work" />
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($recentWork as $project)
                <div data-reveal style="--i: {{ $loop->index }}" class="{{ $loop->index === 2 ? 'sm:hidden lg:block' : '' }}">
                    <x-ui.project-card :project="$project" />
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Products (max 5) --}}
    @if($listedProducts->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-baseline justify-between mb-6" data-reveal>
                <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900">Our products</h2>
                <span class="text-sm text-slate-400 tabular-nums">{{ $products->count() }} apps</span>
            </div>
            <div class="divide-y divide-slate-100 border-y border-slate-100">
                @foreach($products->take(5) as $product)
                <a href="{{ $productLink($product) }}" data-reveal style="--i: {{ $loop->index }}" class="group flex items-center gap-4 py-3.5 transition-colors">
                    <span class="h-11 w-11 shrink-0 overflow-hidden rounded-xl border border-slate-100 bg-white">
                        @if($product->image_url)
                        <img src="{{ $src($product->image_url) }}" alt="" class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-110" loading="lazy">
                        @else
                        <span class="flex h-full items-center justify-center text-xs font-semibold text-slate-400">{{ Str::upper(Str::substr($product->title, 0, 2)) }}</span>
                        @endif
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center gap-2">
                            <span class="text-sm font-medium text-slate-900">{{ $product->title }}</span>
                            <span class="inline-flex items-center gap-1 text-[11px] {{ $product->is_live ? 'text-emerald-600' : 'text-slate-400' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $product->is_live ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                {{ $product->is_live ? 'Available' : 'Coming soon' }}
                            </span>
                        </span>
                        <span class="block text-sm text-slate-500 truncate">{{ Str::before($product->description, "\n") }}</span>
                    </span>
                    <x-ui.platforms :platforms="$product->platforms" size="xs" class="hidden md:flex justify-end max-w-[280px]" />
                    <span class="text-slate-300 group-hover:text-slate-900 transition-all duration-300 group-hover:translate-x-0.5">{!! $arrow !!}</span>
                </a>
                @endforeach
            </div>
            @if($products->count() > 5)
            <div class="mt-5 flex justify-center" data-reveal>
                <a href="/apps-solutions" class="group inline-flex items-center gap-2 h-9 px-4 rounded-full border border-slate-200 text-sm font-medium text-slate-900 hover:bg-slate-50 transition-colors">
                    {{ $products->count() - 5 }} more products {!! $arrow !!}
                </a>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- Process --}}
    @if($processSteps->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 mb-8" data-reveal>How we work</h2>
            <div class="relative" data-reveal>
                <div class="absolute left-0 right-0 top-[11px] hidden lg:block h-px bg-slate-200">
                    <div class="process-line h-px bg-slate-900"></div>
                </div>
                <ol class="relative grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
                    @foreach($processSteps as $step)
                    <li>
                        <span class="relative grid h-6 w-6 place-items-center rounded-full border border-slate-300 bg-white text-[10px] font-medium text-slate-700 tabular-nums">{{ $step->step_number }}</span>
                        <p class="mt-3 text-sm font-medium text-slate-900">{{ $step->title }}</p>
                        @if($step->description)
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed line-clamp-2">{{ $step->description }}</p>
                        @endif
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
    @endif

    {{-- Testimonial --}}
    @if($testimonial = $testimonials->first())
    <section class="pb-16 md:pb-20" data-reveal>
        <figure class="max-w-2xl mx-auto px-4 sm:px-6 text-center">
            <blockquote class="text-lg md:text-xl font-medium tracking-tight text-slate-900 leading-snug">
                &ldquo;{{ $testimonial->quote }}&rdquo;
            </blockquote>
            <figcaption class="mt-5 flex items-center justify-center gap-2.5 text-sm">
                @if($testimonial->client_image_url)
                <img src="{{ $src($testimonial->client_image_url) }}" alt="" class="h-7 w-7 rounded-full object-cover bg-slate-100" loading="lazy">
                @endif
                <span class="font-medium text-slate-900">{{ $testimonial->client_name }}</span>
                <span class="text-slate-400">{{ $testimonial->client_role }}</span>
            </figcaption>
        </figure>
    </section>
    @endif

    {{-- CTA --}}
    <section class="pb-20 md:pb-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
            <div class="relative overflow-hidden flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 rounded-2xl bg-slate-900 px-6 py-7 md:px-8">
                <div class="pointer-events-none absolute inset-0 opacity-[0.15] [background-image:radial-gradient(circle_at_1px_1px,white_1px,transparent_0)] [background-size:18px_18px] [mask-image:linear-gradient(to_left,black,transparent_70%)]" aria-hidden="true"></div>
                <div class="relative">
                    <h2 class="text-lg md:text-xl font-semibold tracking-tight text-white">Have a project in mind?</h2>
                    <p class="mt-1 text-sm text-slate-400">Tell us what you need and we'll take it from there.</p>
                </div>
                <a href="/quote" class="group relative inline-flex shrink-0 items-center gap-2 h-10 px-5 rounded-full bg-white text-slate-900 text-sm font-medium hover:bg-slate-100 transition-colors">
                    Request a quote {!! $arrow !!}
                </a>
            </div>
        </div>
    </section>

</x-layouts.app>
