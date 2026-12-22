<x-layouts.app>
    <x-slot name="title">{{ $settings->seo_title ?? 'Our Portfolio - CleMwa Developers' }}</x-slot>
    <x-slot name="meta_description">{{ $settings->seo_description ?? 'Web platforms, mobile apps and business systems built by CleMwa Developers.' }}</x-slot>

    @php
        // Each project can sit in several groups: Mobile, Web, Desktop, Games.
        $groupsFor = function ($p) {
            $platforms = collect($p->platforms ?? [])->map(fn ($x) => strtolower($x));
            $type = strtolower((string) $p->project_type);
            $g = [];
            if (str_contains($type, 'game')) $g[] = 'Games';
            if ($platforms->intersect(['android', 'ios', 'apple watch', 'wear os'])->isNotEmpty() || str_contains($type, 'mobile')) $g[] = 'Mobile';
            if ($platforms->contains('web') || preg_match('/web|saas|website|erp|marketplace/', $type)) $g[] = 'Web';
            if ($platforms->intersect(['windows', 'macos', 'linux'])->isNotEmpty()) $g[] = 'Desktop';
            return $g;
        };
        $types = $projects->map($groupsFor);
        $filters = collect(['Mobile', 'Web', 'Desktop', 'Games'])->filter(fn ($f) => $types->flatten()->contains($f));
    @endphp

    <x-ui.page-header eyebrow="Portfolio" title="Work we've shipped"
        subtitle="Products and client projects across web, mobile and desktop. Open any of them to see the screens and how it was built." />

    <section class="pb-16 md:pb-20" x-data="pagedList(@js($types->values()), 9)">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-24" x-ref="top">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6" data-reveal>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="setFilter('all')" :class="filter === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">All</button>
                    @foreach($filters as $f)
                    <button type="button" @click="setFilter(@js($f))" :class="filter === @js($f) ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">{{ $f }}</button>
                    @endforeach
                </div>
                <span class="text-xs text-slate-400 tabular-nums"><span x-text="matches.length">{{ $projects->count() }}</span> projects</span>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($projects as $project)
                <div x-show="show({{ $loop->index }})"
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                     @if($loop->index >= 9) x-cloak @endif>
                    <x-ui.project-card :project="$project" />
                </div>
                @endforeach
            </div>

            <x-ui.pager />
        </div>
    </section>

    <x-ui.cta title="Want something like this?" text="Tell us about your idea and we'll take it from there." label="Start a project" />
</x-layouts.app>
