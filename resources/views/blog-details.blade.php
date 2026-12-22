<x-layouts.app>
    <x-slot name="title">{{ $post->title }} | CleMwa Developers Blog</x-slot>
    <x-slot name="meta_description">{{ $post->excerpt ?? Str::limit(strip_tags($post->content ?? ''), 160) }}</x-slot>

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
                            <a href="/blog" class="hover:text-slate-900 transition-colors">Blog</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>
                            <span class="text-slate-900 line-clamp-1">{{ $post->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            @if($post->category)
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-accent-500/20 bg-accent-500/10 text-accent-600 text-xs font-semibold tracking-widest uppercase mb-6">
                {{ $post->category }}
            </div>
            @endif

            <h1 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-900 mb-6 leading-tight">
                {{ $post->title }}
            </h1>

            <div class="flex items-center gap-4">
                @if($post->author_avatar)
                <img src="{{ Str::startsWith($post->author_avatar, 'http') ? $post->author_avatar : Storage::url($post->author_avatar) }}" alt="{{ $post->author_name }}" class="w-10 h-10 rounded-full object-cover">
                @endif
                <div>
                    <div class="text-slate-900 font-semibold text-sm">{{ $post->author_name ?? 'CleMwa Team' }}</div>
                    <div class="text-slate-400 text-xs">{{ $post->published_at?->format('F d, Y') }}</div>
                </div>
            </div>
        </div>
    </section>

    @if($post->featured_image)
    <section class="px-4 -mt-4 mb-10">
        <div class="container mx-auto max-w-4xl">
            <div class="rounded-2xl overflow-hidden border border-slate-200">
                <img src="{{ Str::startsWith($post->featured_image, 'http') ? $post->featured_image : Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover">
            </div>
        </div>
    </section>
    @endif

    {{-- ===================== CONTENT ===================== --}}
    <section class="pb-16 px-4 bg-white">
        <div class="container mx-auto max-w-4xl">
            <div class="text-slate-600 leading-relaxed [&_a]:text-accent-600 [&_h2]:text-slate-900 [&_h2]:font-semibold [&_h2]:text-2xl [&_h2]:mt-8 [&_h2]:mb-4 [&_h3]:text-slate-900 [&_h3]:font-semibold [&_h3]:text-xl [&_h3]:mt-6 [&_h3]:mb-3 [&_strong]:text-slate-800 [&_p]:mb-4">
                {!! $post->content !!}
            </div>

            @if($post->tags && count($post->tags) > 0)
            <div class="flex flex-wrap gap-2 mt-12 pt-8 border-t border-slate-200">
                @foreach($post->tags as $tag)
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-medium">#{{ $tag }}</span>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    {{-- ===================== RELATED POSTS ===================== --}}
    @if($relatedPosts->count() > 0)
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-2xl md:text-3xl font-semibold text-slate-900 mb-10 tracking-tight">More Reading</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedPosts as $related)
                <a href="/blog/{{ $related->slug }}" class="flex flex-col h-full rounded-xl overflow-hidden bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                    <div class="aspect-video overflow-hidden bg-slate-100">
                        @if($related->featured_image)
                            <img src="{{ Str::startsWith($related->featured_image, 'http') ? $related->featured_image : Storage::url($related->featured_image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover" loading="lazy">
                        @endif
                    </div>
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2 line-clamp-2">{{ $related->title }}</h4>
                        <span class="text-xs text-slate-400">{{ $related->published_at?->format('M d, Y') }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layouts.app>
