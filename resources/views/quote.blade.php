<x-layouts.app>
    <x-slot name="title">Request a Quote - CleMwa Developers</x-slot>
    <x-slot name="meta_description">Tell us what you want to build and get an estimate from CleMwa Developers.</x-slot>

    <x-ui.page-header eyebrow="Quote" title="Get an estimate"
        subtitle="Pick the kind of project closest to yours, or describe it in your own words." />

    <section class="pb-16 md:pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($quoteProjects as $project)
                <a href="/contact?subject={{ Str::slug($project->subtitle ?: $project->title) }}" data-reveal style="--i: {{ $loop->index % 3 }}"
                   class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-[0_16px_40px_-24px_rgba(15,23,42,0.35)]">
                    <div class="flex items-center justify-between">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-xs tabular-nums text-slate-600 transition-colors duration-300 group-hover:bg-slate-900 group-hover:text-white">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-slate-300 group-hover:text-slate-900 transition-colors"><x-ui.arrow /></span>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">{{ $project->title }}</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500 line-clamp-3">{{ $project->short_description ?: Str::limit(strip_tags((string) $project->description), 140) }}</p>
                    </div>
                    <span class="mt-auto text-xs font-medium text-slate-900">Get estimate</span>
                </a>
                @endforeach

                <a href="/contact" data-reveal style="--i: {{ $quoteProjects->count() % 3 }}"
                   class="group flex flex-col gap-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-400">
                    <div class="flex items-center justify-between">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white border border-slate-200 text-slate-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        </span>
                        <span class="text-slate-300 group-hover:text-slate-900 transition-colors"><x-ui.arrow /></span>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Something else</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500">Describe your idea and we'll come back with a plan and a price.</p>
                    </div>
                    <span class="mt-auto text-xs font-medium text-slate-900">Tell us about it</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
