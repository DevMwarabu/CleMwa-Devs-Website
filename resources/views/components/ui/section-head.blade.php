@props(['title', 'href' => null, 'link' => null, 'meta' => null])
<div class="flex items-baseline justify-between gap-4 mb-6" data-reveal>
    <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h2>
    @if($href)
    <a href="{{ $href }}" class="text-sm text-slate-500 hover:text-slate-900 transition-colors">{{ $link }}</a>
    @elseif($meta)
    <span class="text-xs text-slate-400 tabular-nums">{{ $meta }}</span>
    @endif
</div>
