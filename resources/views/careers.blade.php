<x-layouts.app>
    <x-slot name="title">Careers - CleMwa Developers</x-slot>
    <x-slot name="meta_description">Join CleMwa Developers and build software people use every day.</x-slot>

    <x-ui.page-header eyebrow="Careers" title="Build software people use"
        subtitle="We're a small team that ships web, mobile and desktop products. If that sounds like you, take a look." />

    <section class="pb-16 md:pb-20" x-data="{ dept: 'all' }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($jobs->isNotEmpty())
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6" data-reveal>
                @if($departments->count() > 1)
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="dept = 'all'" :class="dept === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">All</button>
                    @foreach($departments as $department)
                    <button type="button" @click="dept = @js(Str::slug($department))" :class="dept === @js(Str::slug($department)) ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">{{ $department }}</button>
                    @endforeach
                </div>
                @endif
                <span class="text-xs text-slate-400 tabular-nums">{{ $jobs->count() }} open {{ Str::plural('role', $jobs->count()) }}</span>
            </div>

            <ul class="divide-y divide-slate-100 border-y border-slate-100">
                @foreach($jobs as $job)
                <li x-show="dept === 'all' || dept === @js(Str::slug($job->department ?? ''))" x-transition.opacity data-reveal style="--i: {{ $loop->index % 4 }}">
                    <a href="/careers/{{ $job->slug }}" class="group flex items-center gap-4 py-4">
                        <div class="min-w-0 flex-1">
                            <h2 class="text-sm font-semibold text-slate-900">{{ $job->title }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ collect([$job->department, $job->location, $job->employment_type])->filter()->join(' · ') }}</p>
                        </div>
                        <span class="text-slate-300 group-hover:text-slate-900 transition-colors"><x-ui.arrow /></span>
                    </a>
                </li>
                @endforeach
            </ul>
            @else
            <div class="rounded-2xl border border-dashed border-slate-200 px-6 py-14 text-center" data-reveal>
                <h2 class="text-sm font-semibold text-slate-900">No open roles right now</h2>
                <p class="mt-1 text-sm text-slate-500">We still like hearing from good people. <a href="/contact" class="text-slate-900 underline underline-offset-4 decoration-slate-300 hover:decoration-slate-900">Say hello</a>.</p>
            </div>
            @endif
        </div>
    </section>

    <x-ui.cta title="Don't see your role?" text="Send us a note about what you do best." href="/contact" label="Get in touch" />
</x-layouts.app>
