<x-layouts.app>
    <x-slot name="title">{{ $service->seo_title ?? $service->title . ' - CleMwa Developers' }}</x-slot>
    <x-slot name="meta_description">{{ $service->seo_description ?? Str::limit(strip_tags($service->short_description ?? $service->description ?? ''), 160) }}</x-slot>

    {{-- ===================== HERO ===================== --}}
    <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 bg-white">
        <div class="container mx-auto px-4">
            {{-- Breadcrumb --}}
            <nav class="flex mb-8 text-sm text-slate-400" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 flex-wrap gap-y-1">
                    <li class="inline-flex items-center">
                        <a href="/" class="hover:text-slate-900 transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <a href="/services" class="hover:text-slate-900 transition-colors">Services</a>
                        </div>
                    </li>
                    @if($service->category)
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <span class="text-slate-500">{{ $service->category->name }}</span>
                        </div>
                    </li>
                    @endif
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <span class="text-slate-900">{{ $service->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    @if($service->category)
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-accent-500/20 bg-accent-500/10 text-accent-600 text-xs font-semibold tracking-widest uppercase mb-6">
                        {{ $service->category->name }}
                    </div>
                    @endif

                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-slate-900 mb-6 leading-tight">
                        {{ $service->title }}
                    </h1>

                    <p class="text-lg md:text-xl text-slate-500 leading-relaxed mb-10">
                        {{ $service->short_description ?? Str::limit(strip_tags($service->description ?? ''), 200) }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/quote" class="px-8 py-4 bg-accent-500 hover:bg-accent-600 text-white font-semibold rounded-md transition-colors text-center">
                            Request a Quote
                        </a>
                        <a href="/contact" class="px-8 py-4 border border-slate-300 hover:bg-slate-50 text-slate-900 font-semibold rounded-md transition-colors text-center inline-flex items-center justify-center gap-2">
                            Book a Consultation
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <div class="relative">
                    @if($service->image_url)
                    <div class="rounded-2xl overflow-hidden border border-slate-200">
                        <img src="{{ Str::startsWith($service->image_url, 'http') ? $service->image_url : Storage::url($service->image_url) }}" alt="{{ $service->title }}" class="w-full h-80 object-cover" loading="lazy">
                    </div>
                    @else
                    <div class="w-full h-80 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center">
                        <div class="w-24 h-24 rounded-2xl bg-accent-500/10 flex items-center justify-center">
                            @if($service->icon_svg)
                                {!! $service->icon_svg !!}
                            @else
                                <svg class="w-12 h-12 text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Floating price badge --}}
                    @if($service->starting_price)
                    <div class="absolute -bottom-4 -left-4 px-6 py-4 rounded-2xl bg-white border border-slate-200 shadow-lg">
                        <div class="text-xs text-slate-400 mb-1 uppercase tracking-widest font-semibold">Starting From</div>
                        <div class="text-2xl font-bold text-slate-900">{{ $service->starting_price }}</div>
                    </div>
                    @endif

                    {{-- Timeline badge --}}
                    @if($service->typical_timeline)
                    <div class="absolute -top-4 -right-4 px-5 py-3 rounded-2xl bg-white border border-slate-200 shadow-lg">
                        <div class="flex items-center gap-2 text-accent-600 font-semibold text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $service->typical_timeline }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== CONTENT BODY ===================== --}}
    <div class="py-24 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">

                {{-- Main content column --}}
                <div class="lg:col-span-2 space-y-16">

                    {{-- Detailed Description --}}
                    @if($service->detailed_description)
                    <div>
                        <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Overview</h2>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-900 mb-6">About This Service</h3>
                        <div class="text-slate-500 leading-relaxed">
                            {!! $service->detailed_description !!}
                        </div>
                    </div>
                    @endif

                    {{-- Key Features --}}
                    @if($service->key_features && count($service->key_features) > 0)
                    <div>
                        <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Capabilities</h2>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-900 mb-8">Key Features</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($service->key_features as $feature)
                            <div class="flex items-start gap-4 p-5 rounded-xl bg-white border border-slate-200">
                                <div class="w-8 h-8 rounded-lg bg-accent-500/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4 text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="text-slate-700 font-medium leading-snug">{{ $feature }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Business Benefits --}}
                    @if($service->business_benefits && count($service->business_benefits) > 0)
                    <div>
                        <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Value</h2>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-900 mb-8">Business Benefits</h3>
                        <div class="space-y-4">
                            @foreach($service->business_benefits as $index => $benefit)
                            <div class="flex items-start gap-5 p-5 rounded-xl bg-white border border-slate-200">
                                <div class="w-8 h-8 rounded-lg bg-accent-500/10 flex items-center justify-center shrink-0 mt-0.5 font-bold text-accent-600 text-sm">{{ $index + 1 }}</div>
                                <span class="text-slate-700 font-medium leading-relaxed">{{ $benefit }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Details Card --}}
                    <div class="rounded-2xl bg-white border border-slate-200 p-7 space-y-5 sticky top-28">
                        <h3 class="text-lg font-bold text-slate-900">Service Details</h3>
                        <hr class="border-slate-200">

                        @if($service->category)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-500">Category</span>
                            <span class="text-sm font-semibold text-slate-900">{{ $service->category->name }}</span>
                        </div>
                        @endif

                        @if($service->typical_timeline)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-500">Typical Timeline</span>
                            <span class="text-sm font-semibold text-slate-900">{{ $service->typical_timeline }}</span>
                        </div>
                        @endif

                        @if($service->starting_price)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-500">Starting Price</span>
                            <span class="text-sm font-bold text-accent-600">{{ $service->starting_price }}</span>
                        </div>
                        @endif

                        <hr class="border-slate-200">
                        <a href="/quote" class="block w-full px-6 py-3.5 bg-accent-500 hover:bg-accent-600 text-white font-semibold rounded-md transition-colors text-center">
                            Request a Quote
                        </a>
                        <a href="/contact" class="block w-full px-6 py-3.5 border border-slate-300 hover:bg-slate-50 text-slate-900 font-semibold rounded-md transition-colors text-center">
                            Book a Consultation
                        </a>
                    </div>

                    {{-- Related Services --}}
                    @if($relatedServices->count() > 0)
                    <div class="rounded-2xl bg-white border border-slate-200 p-7">
                        <h3 class="text-lg font-bold text-slate-900 mb-5">Related Services</h3>
                        <div class="space-y-3">
                            @foreach($relatedServices as $related)
                            <a href="/services/{{ $related->slug }}" class="flex items-center gap-4 p-4 rounded-xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-200">
                                <div class="w-10 h-10 rounded-lg bg-accent-500/10 flex items-center justify-center shrink-0">
                                    @if($related->icon_svg)
                                        {!! $related->icon_svg !!}
                                    @else
                                        <svg class="w-5 h-5 text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">{{ $related->title }}</h4>
                                    @if($related->typical_timeline)
                                    <span class="text-xs text-slate-400">{{ $related->typical_timeline }}</span>
                                    @endif
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== CTA ===================== --}}
    <section class="py-24 bg-accent-500 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Ready to get started with {{ $service->title }}?</h2>
            <p class="text-lg text-white/90 mb-10 max-w-2xl mx-auto">Let's discuss your project requirements and build something exceptional together.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="/quote" class="px-8 py-4 bg-white hover:bg-slate-100 text-accent-600 font-semibold rounded-md transition-colors w-full sm:w-auto">
                    Request a Quote
                </a>
                <a href="/contact" class="px-8 py-4 border border-white/40 hover:bg-white/10 text-white font-semibold rounded-md transition-colors w-full sm:w-auto">
                    Contact Us
                </a>
            </div>
        </div>
    </section>

</x-layouts.app>
