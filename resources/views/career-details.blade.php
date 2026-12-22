<x-layouts.app>
    <x-slot name="title">{{ $job->title }} | Careers - CleMwa Developers</x-slot>
    <x-slot name="meta_description">{{ Str::limit(strip_tags($job->description ?? ''), 160) }}</x-slot>

    {{-- ===================== HERO ===================== --}}
    <section class="pt-8 pb-10 md:pt-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex mb-8 text-sm text-slate-400" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 flex-wrap gap-y-1">
                    <li class="inline-flex items-center">
                        <a href="/" class="hover:text-slate-900 transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <a href="/careers" class="hover:text-slate-900 transition-colors">Careers</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <span class="text-slate-900 line-clamp-1">{{ $job->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            @if($job->department)
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-accent-500/20 bg-accent-500/10 text-accent-600 text-xs font-semibold tracking-widest uppercase mb-6">
                {{ $job->department }}
            </div>
            @endif

            <h1 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-900 mb-6 leading-tight">
                {{ $job->title }}
            </h1>

            <div class="flex flex-wrap gap-4 text-sm text-slate-500 mb-10">
                @if($job->location)
                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-accent-500"></i>{{ $job->location }}</span>
                @endif
                @if($job->employment_type)
                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-briefcase text-accent-500"></i>{{ $job->employment_type }}</span>
                @endif
                @if($job->salary_range)
                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-sack-dollar text-accent-500"></i>{{ $job->salary_range }}</span>
                @endif
            </div>

            <a href="/contact?subject={{ urlencode('Application: '.$job->title) }}" class="inline-block px-8 py-4 bg-accent-500 hover:bg-accent-600 text-white font-semibold rounded-md transition-colors">
                Apply Now
            </a>
        </div>
    </section>

    {{-- ===================== CONTENT ===================== --}}
    <section class="pb-16 px-4 bg-white">
        <div class="container mx-auto max-w-4xl">
            @if($job->description)
            <div class="text-slate-600 leading-relaxed mb-12 [&_a]:text-accent-600 [&_h2]:text-slate-900 [&_h2]:font-semibold [&_h3]:text-slate-900 [&_h3]:font-semibold [&_strong]:text-slate-800">
                {!! $job->description !!}
            </div>
            @endif

            @if($job->requirements && count($job->requirements) > 0)
            <div class="mb-12">
                <h3 class="text-xl font-semibold text-slate-900 mb-4">Requirements</h3>
                <ul class="space-y-3">
                    @foreach($job->requirements as $requirement)
                    <li class="flex items-start gap-3 text-slate-600">
                        <i class="fa-solid fa-check text-accent-500 mt-1 shrink-0"></i>
                        <span>{{ $requirement }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if($job->responsibilities)
            <div class="mb-12">
                <h3 class="text-xl font-semibold text-slate-900 mb-4">Responsibilities</h3>
                <div class="text-slate-600 leading-relaxed">
                    {!! nl2br(e($job->responsibilities)) !!}
                </div>
            </div>
            @endif

            <div class="p-8 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <h3 class="text-xl font-semibold text-slate-900 mb-3">Ready to apply?</h3>
                <p class="text-slate-500 mb-6">Send us your details and we'll get back to you about next steps.</p>
                <a href="/contact?subject={{ urlencode('Application: '.$job->title) }}" class="inline-block px-8 py-4 bg-accent-500 hover:bg-accent-600 text-white font-semibold rounded-md transition-colors">
                    Apply Now
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== RELATED ROLES ===================== --}}
    @if($relatedJobs->count() > 0)
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-2xl md:text-3xl font-semibold text-slate-900 mb-10 tracking-tight">Other Open Roles</h3>
            <div class="space-y-4">
                @foreach($relatedJobs as $related)
                <a href="/careers/{{ $related->slug }}" class="group flex items-center justify-between gap-4 p-6 rounded-2xl bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                    <div>
                        <h4 class="text-lg font-semibold text-slate-900">{{ $related->title }}</h4>
                        <span class="text-sm text-slate-500">{{ $related->location }}</span>
                    </div>
                    <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-accent-500 transition-colors"></i>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layouts.app>
