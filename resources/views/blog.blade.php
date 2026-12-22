<x-layouts.app>
    <x-slot name="title">Blog - CleMwa Developers</x-slot>
    <x-slot name="meta_description">Notes on software, product and engineering from the CleMwa Developers team.</x-slot>

    @php
        $src = fn ($path) => $path ? (Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::url($path)) : null;
        $keys = $posts->map(fn ($p) => $p->category ?: 'Other');
    @endphp

    <x-ui.page-header eyebrow="Blog" title="Notes from the studio"
        subtitle="What we're building, what we've learned and how we work." />

    <section class="pb-16 md:pb-20" x-data="pagedList(@js($keys->values()), 9)">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-24" x-ref="top">
            @if($posts->isNotEmpty())
            @if($categories->count() > 1)
            <div class="flex flex-wrap gap-1.5 mb-6" data-reveal>
                <button type="button" @click="setFilter('all')" :class="filter === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">All</button>
                @foreach($categories as $category)
                <button type="button" @click="setFilter(@js($category))" :class="filter === @js($category) ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'" class="h-8 px-3.5 rounded-full border text-xs font-medium transition-colors">{{ $category }}</button>
                @endforeach
            </div>
            @endif

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($posts as $post)
                <a href="/blog/{{ $post->slug }}" x-show="show({{ $loop->index }})" @if($loop->index >= 9) x-cloak @endif
                   x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                   class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-[0_16px_40px_-24px_rgba(15,23,42,0.35)]">
                    <div class="aspect-[16/9] overflow-hidden bg-slate-50 border-b border-slate-100">
                        @if($post->featured_image)
                        <img src="{{ $src($post->featured_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]" loading="lazy">
                        @else
                        <div class="dot-grid h-full w-full opacity-60"></div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <p class="text-[11px] text-slate-400">{{ collect([$post->category, $post->published_at?->format('M j, Y')])->filter()->join(' · ') }}</p>
                        <h2 class="mt-1.5 text-sm font-semibold text-slate-900 line-clamp-2">{{ $post->title }}</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500 line-clamp-2">{{ $post->excerpt ?? Str::limit(strip_tags($post->content ?? ''), 120) }}</p>
                    </div>
                </a>
                @endforeach
            </div>

            <x-ui.pager />
            @else
            <div class="rounded-2xl border border-dashed border-slate-200 px-6 py-14 text-center" data-reveal>
                <h2 class="text-sm font-semibold text-slate-900">No posts yet</h2>
                <p class="mt-1 text-sm text-slate-500">Check back soon.</p>
            </div>
            @endif
        </div>
    </section>
</x-layouts.app>
