<x-layouts.app>
    <x-slot name="title">Careers - CleMwa Developers</x-slot>
    <x-slot name="meta_description">Join CleMwa Developers and work on software that powers businesses, organizations, and governments.</x-slot>

    {{-- ===================== HERO ===================== --}}
    <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 bg-white">
        <div class="container mx-auto px-4 text-center max-w-4xl">
            <nav class="flex justify-center mb-8 text-sm text-slate-400" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/" class="hover:text-slate-900 transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-400" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <span class="ml-1 md:ml-2 text-slate-900">Careers</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-accent-500/20 bg-accent-500/10 text-accent-600 text-xs font-semibold tracking-widest uppercase mb-6">
                Join Our Team
            </div>

            <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-slate-900 mb-6 leading-tight">
                Build Your Career With Us
            </h1>

            <p class="text-lg md:text-xl text-slate-500 leading-relaxed mb-10 mx-auto max-w-2xl">
                We're looking for talented people who want to work on software that makes a real difference for businesses, organizations, and governments.
            </p>
        </div>
    </section>

    {{-- ===================== OPEN ROLES ===================== --}}
    <section class="py-24 bg-slate-50 border-t border-slate-200" x-data="{ activeDept: 'all' }">
        <div class="container mx-auto px-4 max-w-5xl">
            @if($departments->count() > 0)
            <div class="flex flex-wrap gap-2 mb-12 justify-center">
                <button @click="activeDept = 'all'"
                    :class="activeDept === 'all' ? 'bg-accent-500 text-white border-accent-500' : 'bg-white text-slate-500 border-slate-300 hover:border-accent-400 hover:text-slate-900'"
                    class="px-4 py-1.5 rounded-full border text-xs font-semibold transition-colors">
                    All Departments
                </button>
                @foreach($departments as $department)
                <button @click="activeDept = '{{ Str::slug($department) }}'"
                    :class="activeDept === '{{ Str::slug($department) }}' ? 'bg-accent-500 text-white border-accent-500' : 'bg-white text-slate-500 border-slate-300 hover:border-accent-400 hover:text-slate-900'"
                    class="px-4 py-1.5 rounded-full border text-xs font-semibold transition-colors">
                    {{ $department }}
                </button>
                @endforeach
            </div>
            @endif

            @if($jobs->count() > 0)
            <div class="space-y-4">
                @foreach($jobs as $job)
                <div x-show="activeDept === 'all' || activeDept === '{{ Str::slug($job->department ?? '') }}'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100">
                    <a href="/careers/{{ $job->slug }}" class="group flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $job->title }}</h3>
                            <div class="flex flex-wrap gap-3 text-sm text-slate-500">
                                @if($job->department)
                                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-building text-accent-500"></i>{{ $job->department }}</span>
                                @endif
                                @if($job->location)
                                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-accent-500"></i>{{ $job->location }}</span>
                                @endif
                                @if($job->employment_type)
                                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-briefcase text-accent-500"></i>{{ $job->employment_type }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="shrink-0 px-6 py-3 bg-accent-500/10 group-hover:bg-accent-500 text-accent-600 group-hover:text-white font-semibold text-sm rounded-md transition-colors text-center">
                            View Role
                        </span>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-20">
                <i class="fa-solid fa-briefcase text-5xl text-slate-300 mb-6"></i>
                <h3 class="text-2xl font-bold text-slate-900 mb-2">No open roles right now</h3>
                <p class="text-slate-500 mb-8">We're not hiring at the moment, but we're always glad to hear from talented people.</p>
                <a href="/contact?subject=General+Application" class="inline-block px-8 py-4 bg-accent-500 hover:bg-accent-600 text-white font-semibold rounded-md transition-colors">
                    Send a General Application
                </a>
            </div>
            @endif
        </div>
    </section>
</x-layouts.app>
