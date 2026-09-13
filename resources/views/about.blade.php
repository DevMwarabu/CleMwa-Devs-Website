<x-layouts.app>
    <x-slot name="title">{{ $settings->hero_title ?? 'About Us - CleMwa Developers' }}</x-slot>
    <x-slot name="meta_description">{{ Str::limit(strip_tags($settings->overview ?? ''), 160) }}</x-slot>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl">
                <nav class="flex mb-8 text-sm text-slate-400" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="/" class="hover:text-slate-900 transition-colors">Home</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mx-1 text-slate-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <span class="ml-1 md:ml-2 text-slate-900">About Us</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 mb-6 leading-tight">
                    {{ $settings->hero_title ?? 'About CleMwa Developers' }}
                </h1>

                <p class="text-lg md:text-xl text-slate-500 leading-relaxed mb-10 max-w-2xl">
                    {{ $settings->hero_description ?? 'Building innovative software solutions that empower businesses, organizations, and governments through modern technology, secure architecture, and exceptional user experiences.' }}
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/quote" class="px-8 py-4 bg-accent-500 hover:bg-accent-600 text-white font-semibold rounded-md transition-colors text-center">
                        Start Your Project
                    </a>
                    <a href="/contact" class="px-8 py-4 border border-slate-300 hover:bg-slate-50 text-slate-900 font-semibold rounded-md transition-colors text-center inline-flex items-center justify-center gap-2">
                        Contact Us
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Overview & Story -->
    <section class="py-20 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
                <div>
                    <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Company Overview</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Who We Are</h3>
                    <div class="text-slate-500 leading-relaxed space-y-4 [&_a]:text-accent-600 [&_strong]:text-slate-700">
                        {!! $settings->overview ?? '<p>We are a premier software engineering firm committed to delivering high-quality digital solutions.</p>' !!}
                    </div>
                </div>
                <div>
                    <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Our Story</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">How It Started</h3>
                    <div class="text-slate-500 leading-relaxed space-y-4 [&_a]:text-accent-600 [&_strong]:text-slate-700">
                        {!! $settings->our_story ?? '<p>Founded with a vision to transform the digital landscape, we have grown from a small team to a global technology partner.</p>' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="p-10 md:p-12 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </span>
                        Our Mission
                    </h3>
                    <div class="text-xl text-slate-600 leading-relaxed italic">
                        {!! $settings->mission ?? '"To empower businesses through innovative, secure, scalable, and intelligent software solutions that create measurable value."' !!}
                    </div>
                </div>

                <div class="p-10 md:p-12 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </span>
                        Our Vision
                    </h3>
                    <div class="text-xl text-slate-600 leading-relaxed italic">
                        {!! $settings->vision ?? '"To become a globally recognized software engineering company delivering world-class digital solutions that transform industries and improve lives."' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    @if($coreValues->count() > 0)
    <section class="py-24 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Our Principles</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Core Values</h3>
                <p class="text-lg text-slate-500">The fundamental beliefs that guide our behavior, decision-making, and how we interact with our clients and each other.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($coreValues as $value)
                <div class="p-8 rounded-xl bg-white border border-slate-200">
                    <div class="w-12 h-12 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600 mb-6">
                        @if($value->icon)
                            <i class="{{ $value->icon }} text-xl"></i>
                        @else
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        @endif
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">{{ $value->title }}</h4>
                    <p class="text-slate-500 leading-relaxed">{{ $value->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Statistics -->
    @if($statistics->count() > 0)
    <section class="py-12 bg-accent-500 relative overflow-hidden">
        <div class="relative z-10 flex overflow-hidden group">
            <div class="flex animate-marquee group-hover:[animation-play-state:paused] whitespace-nowrap">
                @foreach($statistics as $stat)
                <div class="flex items-center gap-4 px-12 py-4 border-r border-white/20 shrink-0">
                    <div class="text-3xl md:text-5xl font-extrabold text-white">{{ $stat->value }}</div>
                    <div class="text-white/80 font-medium uppercase tracking-wider text-xs md:text-sm whitespace-normal leading-tight max-w-[120px]">{{ $stat->label }}</div>
                </div>
                @endforeach
            </div>

            <!-- Duplicate for seamless looping -->
            <div class="flex animate-marquee group-hover:[animation-play-state:paused] whitespace-nowrap absolute top-0" style="left: 100%;">
                @foreach($statistics as $stat)
                <div class="flex items-center gap-4 px-12 py-4 border-r border-white/20 shrink-0">
                    <div class="text-3xl md:text-5xl font-extrabold text-white">{{ $stat->value }}</div>
                    <div class="text-white/80 font-medium uppercase tracking-wider text-xs md:text-sm whitespace-normal leading-tight max-w-[120px]">{{ $stat->label }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <style>
            @keyframes marquee {
                0% { transform: translateX(0%); }
                100% { transform: translateX(-100%); }
            }
            .animate-marquee {
                animation: marquee 30s linear infinite;
            }
        </style>
    </section>
    @endif

    <!-- Team Section -->
    @if($teamMembers->count() > 0)
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Our People</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Meet The Team</h3>
                <p class="text-lg text-slate-500">The brilliant minds behind our innovative solutions.</p>
            </div>

            <div class="flex flex-wrap justify-center gap-8">
                @foreach($teamMembers as $member)
                <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden w-full max-w-[300px] text-center">
                    <div class="aspect-square overflow-hidden bg-slate-100">
                        @if($member->photo_url)
                            <img src="{{ Str::startsWith($member->photo_url, 'http') ? $member->photo_url : Storage::url($member->photo_url) }}" alt="{{ $member->name }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-slate-900 mb-1">{{ $member->name }}</h4>
                        <p class="text-accent-600 text-sm font-medium mb-4">{{ $member->position }}</p>
                        @if($member->biography)
                            <p class="text-slate-500 text-sm mb-4 line-clamp-3">{{ $member->biography }}</p>
                        @endif

                        @if($member->social_links)
                        <div class="flex items-center justify-center gap-3 mt-4 pt-4 border-t border-slate-200">
                            @foreach($member->social_links as $link)
                                <a href="{{ $link['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-slate-900 transition-colors">
                                    <i class="{{ $link['icon'] ?? 'fa-solid fa-link' }}"></i>
                                </a>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Timeline / Our Journey -->
    @if($timelineEvents->count() > 0)
    <section class="py-24 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4 max-w-5xl">
            <div class="text-center mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Our Journey</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Company Timeline</h3>
            </div>

            <div class="relative border-l border-slate-200 ml-3 md:ml-6 space-y-12 pb-4">
                @foreach($timelineEvents as $event)
                <div class="relative pl-8 md:pl-12">
                    <div class="absolute w-6 h-6 bg-white border-2 border-accent-500 rounded-full -left-[13px] top-1"></div>
                    <div class="text-accent-600 font-bold mb-2">{{ $event->date }}</div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">{{ $event->title }}</h4>
                    <p class="text-slate-500 leading-relaxed max-w-3xl">{{ $event->description }}</p>
                    @if($event->image_url)
                        <img src="{{ Str::startsWith($event->image_url, 'http') ? $event->image_url : Storage::url($event->image_url) }}" alt="{{ $event->title }}" class="mt-6 rounded-xl border border-slate-200 max-w-md w-full" loading="lazy">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Technologies -->
    @if($technologies->count() > 0)
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Our Stack</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Technologies We Use</h3>
                <p class="text-lg text-slate-500">We leverage modern, enterprise-grade technologies to build scalable and secure solutions.</p>
            </div>

            <div class="flex flex-wrap justify-center gap-6 md:gap-10 pt-8">
                @foreach($technologies->unique('name') as $tech)
                <div class="flex flex-col items-center gap-3">
                    <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center">
                        @if($tech->icon_url)
                            <img src="{{ Str::startsWith($tech->icon_url, 'http') ? $tech->icon_url : Storage::url($tech->icon_url) }}" alt="{{ $tech->name }}" class="w-10 h-10 object-contain" loading="lazy">
                        @else
                            <i class="{{ $tech->icon_class ?? 'fa-solid fa-microchip' }} text-2xl text-slate-400"></i>
                        @endif
                    </div>
                    <span class="text-sm font-medium text-slate-500">{{ $tech->name }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Industries Served -->
    @if($industries->count() > 0)
    <section class="py-24 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Our Reach</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Industries We Serve</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($industries as $industry)
                <div class="p-6 rounded-xl bg-white border border-slate-200">
                    <div class="w-10 h-10 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600 mb-4">
                        <i class="{{ $industry->icon ?? 'fa-solid fa-building' }}"></i>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 mb-2">{{ $industry->name }}</h4>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $industry->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Testimonials -->
    @if($testimonials->count() > 0)
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Client Success</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">What Our Clients Say</h3>
                <p class="text-lg text-slate-500">Don't just take our word for it. Here is what our partners say about working with us.</p>
            </div>

            @php
                $bentoClasses = [
                    0 => 'sm:col-span-2 lg:row-span-2',
                    1 => 'md:col-span-2',
                    2 => '',
                    3 => '',
                ];
            @endphp

            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4 lg:grid-rows-2">
                @foreach($testimonials as $index => $testimonial)
                @php
                    $class = $bentoClasses[$index % 4] ?? '';
                @endphp
                <div class="{{ $class }} p-6 md:p-8 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                    <blockquote class="flex flex-col justify-between h-full gap-6">
                        <p class="text-xl font-medium text-slate-700 italic leading-relaxed">"{{ $testimonial->quote }}"</p>

                        <div class="flex items-center gap-4 mt-auto">
                            <div class="w-12 h-12 rounded-full bg-slate-200 overflow-hidden shrink-0 border border-slate-200">
                                @if($testimonial->client_image_url)
                                    <img src="{{ Str::startsWith($testimonial->client_image_url, 'http') ? $testimonial->client_image_url : Storage::url($testimonial->client_image_url) }}" alt="{{ $testimonial->client_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-500 font-bold uppercase text-sm">
                                        {{ substr($testimonial->client_name, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <cite class="text-sm font-bold text-slate-900 not-italic">{{ $testimonial->client_name }}</cite>
                                <span class="block text-sm text-accent-600 font-medium">{{ $testimonial->client_role }}</span>
                            </div>
                        </div>
                    </blockquote>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Certifications & Awards -->
    @if($certifications->count() > 0 || $awards->count() > 0)
    <section class="py-24 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Certifications -->
                @if($certifications->count() > 0)
                <div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                        <i class="fa-solid fa-certificate text-accent-500"></i> Certifications & Standards
                    </h3>
                    <div class="space-y-6">
                        @foreach($certifications as $cert)
                        <div class="p-6 rounded-xl bg-white border border-slate-200">
                            <h4 class="text-lg font-bold text-slate-900 mb-2">{{ $cert->title }}</h4>
                            <p class="text-sm text-slate-500">{{ $cert->description }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Awards -->
                @if($awards->count() > 0)
                <div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                        <i class="fa-solid fa-trophy text-accent-500"></i> Awards & Recognition
                    </h3>
                    <div class="space-y-6">
                        @foreach($awards as $award)
                        <div class="p-6 rounded-xl bg-white border border-slate-200 flex gap-6 items-start">
                            <div class="font-bold text-accent-600 shrink-0">{{ $award->year }}</div>
                            <div>
                                <h4 class="text-lg font-bold text-slate-900 mb-2">{{ $award->name }}</h4>
                                <p class="text-sm text-slate-500">{{ $award->description }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- Office Locations -->
    @if($officeLocations->count() > 0)
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Global Presence</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Our Offices</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($officeLocations as $office)
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-200">
                    <h4 class="text-2xl font-bold text-slate-900 mb-6">{{ $office->name }}</h4>
                    <div class="space-y-4 text-slate-600">
                        <div class="flex gap-4">
                            <i class="fa-solid fa-location-dot text-accent-500 mt-1"></i>
                            <span>{{ $office->address }}</span>
                        </div>
                        @if($office->phone)
                        <div class="flex gap-4">
                            <i class="fa-solid fa-phone text-accent-500 mt-1"></i>
                            <span>{{ $office->phone }}</span>
                        </div>
                        @endif
                        @if($office->email)
                        <div class="flex gap-4">
                            <i class="fa-solid fa-envelope text-accent-500 mt-1"></i>
                            <span>{{ $office->email }}</span>
                        </div>
                        @endif
                        @if($office->office_hours)
                        <div class="flex gap-4">
                            <i class="fa-solid fa-clock text-accent-500 mt-1"></i>
                            <span>{{ $office->office_hours }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FAQs -->
    @if($faqs->count() > 0)
    <section class="py-24 bg-slate-50 border-y border-slate-200">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="text-center mb-16">
                <h2 class="text-xs font-bold tracking-widest text-accent-600 uppercase mb-3">Learn More</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">Frequently Asked Questions</h3>
            </div>

            <div class="space-y-4" x-data="{ active: null }">
                @foreach($faqs as $index => $faq)
                <div class="border border-slate-200 rounded-lg bg-white overflow-hidden">
                    <button @click="active === {{ $index }} ? active = null : active = {{ $index }}" class="w-full flex items-center justify-between p-6 text-left focus:outline-none">
                        <span class="font-bold text-slate-900 pr-4">{{ $faq->question }}</span>
                        <svg class="w-5 h-5 text-accent-500 transform transition-transform duration-300" :class="active === {{ $index }} ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="active === {{ $index }}" x-collapse>
                        <div class="p-6 pt-0 text-slate-500 leading-relaxed border-t border-slate-200 mt-2">
                            {!! $faq->answer !!}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section class="py-24 bg-accent-500 text-center">
        <div class="container mx-auto px-4 max-w-4xl">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-6 leading-tight">
                {{ $settings->cta_heading ?? "Let's Build Something Amazing Together" }}
            </h2>
            <p class="text-lg text-white/90 mb-10 leading-relaxed">
                {{ $settings->cta_description ?? "Whether you're a startup, enterprise, government institution, or growing business, we're ready to help you transform your ideas into reliable digital solutions." }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/quote" class="px-8 py-4 bg-white hover:bg-slate-100 text-accent-600 font-semibold rounded-md transition-colors">
                    Request a Quote
                </a>
                <a href="/contact" class="px-8 py-4 border border-white/40 hover:bg-white/10 text-white font-semibold rounded-md transition-colors">
                    Contact Us
                </a>
            </div>
        </div>
    </section>

</x-layouts.app>
