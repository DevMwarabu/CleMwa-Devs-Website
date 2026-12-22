<x-layouts.app>
    <x-slot name="title">{{ $settings->seo_title ?? 'Our Services - CleMwa Developers' }}</x-slot>
    <x-slot name="meta_description">{{ $settings->seo_description ?? 'Websites, mobile apps and business software, designed, built and supported by CleMwa Developers.' }}</x-slot>

    @php
        $categories = $categories->filter(fn ($c) => $c->services->isNotEmpty());
        $tools = $technologies->pluck('name')->filter()->unique()->values();
    @endphp

    <x-ui.page-header eyebrow="Services" title="What we can build for you"
        subtitle="From the first sketch to launch and beyond: websites, mobile apps and the systems behind them.">
        <a href="/quote" class="group inline-flex items-center gap-2 h-10 px-5 rounded-full bg-slate-900 text-white text-sm font-medium hover:bg-slate-700 transition-colors">Request a quote <x-ui.arrow /></a>
        <a href="/contact" class="inline-flex items-center h-10 px-5 rounded-full text-sm font-medium text-slate-900 border border-slate-200 bg-white hover:bg-slate-50 transition-colors">Talk to us</a>
    </x-ui.page-header>

    {{-- All services --}}
    <section class="pb-16 md:pb-20" x-data="{ cat: 'all' }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($categories->count() > 1)
            <div class="flex flex-wrap gap-1.5 mb-6" data-reveal>
                <button type="button" @click="cat = 'all'" :class="cat === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">All</button>
                @foreach($categories as $c)
                <button type="button" @click="cat = '{{ $c->id }}'" :class="cat === '{{ $c->id }}' ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">{{ $c->name }}</button>
                @endforeach
            </div>
            @endif

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($allServices as $service)
                <a href="/services/{{ $service->slug }}" data-reveal style="--i: {{ $loop->index % 3 }}"
                   x-show="cat === 'all' || cat === '{{ $service->service_category_id }}'"
                   x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                   class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-[0_16px_40px_-24px_rgba(15,23,42,0.35)]">
                    <div class="flex items-center justify-between">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-700 transition-colors duration-300 group-hover:bg-slate-900 group-hover:text-white [&>svg]:h-5 [&>svg]:w-5">
                            @if($service->icon_svg){!! $service->icon_svg !!}@else<span class="text-xs tabular-nums">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>@endif
                        </span>
                        <span class="text-slate-300 group-hover:text-slate-900 transition-colors"><x-ui.arrow /></span>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">{{ $service->title }}</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500 line-clamp-3">{{ $service->short_description ?? Str::limit(strip_tags($service->description ?? ''), 150) }}</p>
                    </div>
                    @if($service->key_features && count($service->key_features) > 0)
                    <ul class="mt-auto space-y-1.5 border-t border-slate-100 pt-4">
                        @foreach(array_slice($service->key_features, 0, 3) as $feature)
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span class="truncate">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tools --}}
    @if($tools->isNotEmpty())
    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 p-6 md:p-8 grid md:grid-cols-[1fr_2fr] gap-6 items-center" data-reveal>
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-slate-900">Tools we use</h2>
                    <p class="mt-1 text-sm text-slate-500">Proven, well-supported technology, picked for each project.</p>
                </div>
                <ul class="flex flex-wrap gap-1.5">
                    @foreach($tools as $tool)
                    <li class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-900 hover:text-white">{{ $tool }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
    @endif

    <x-ui.faq :faqs="$faqs" />

    <x-ui.cta />
</x-layouts.app>
