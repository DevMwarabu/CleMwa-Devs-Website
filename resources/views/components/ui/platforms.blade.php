@props(['platforms' => [], 'size' => 'sm'])
@php
    $icon = function (string $p) {
        $p = strtolower($p);
        if (str_contains($p, 'watch') || str_contains($p, 'wear')) return '<rect x="7" y="6" width="10" height="12" rx="3"/><path d="M9 6l.6-3h4.8l.6 3M9 18l.6 3h4.8l.6-3"/>';
        if (in_array($p, ['android', 'ios', 'mobile'])) return '<rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/>';
        if (in_array($p, ['windows', 'macos', 'desktop', 'linux'])) return '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>';
        return '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/>';
    };
    $list = collect($platforms ?? [])->filter()->values();
@endphp
@if($list->isNotEmpty())
<ul {{ $attributes->merge(['class' => 'flex flex-wrap gap-1.5']) }}>
    @foreach($list as $p)
    <li class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white {{ $size === 'xs' ? 'h-5 px-2 text-[10px]' : 'h-6 px-2.5 text-[11px]' }} font-medium text-slate-600">
        <svg class="{{ $size === 'xs' ? 'w-2.5 h-2.5' : 'w-3 h-3' }} text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon($p) !!}</svg>
        {{ $p }}
    </li>
    @endforeach
</ul>
@endif
