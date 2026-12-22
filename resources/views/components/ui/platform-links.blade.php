{{-- "Available on": one card per platform with the links that open or install it there. --}}
@props(['platforms' => [], 'links' => [], 'upcoming' => false])
@php
    $links = collect($links ?? [])->filter(fn ($l) => ! empty($l['url']))->values();
    $is = fn ($l, array $needles) => \Illuminate\Support\Str::contains(strtolower(($l['label'] ?? '').' '.$l['url']), $needles);
    $isStore = fn ($l) => $is($l, ['play.google', 'apps.apple', '.exe', '.dmg', 'microsoft.com/store']);

    $kinds = [
        'android' => ['sub' => 'Phones and tablets', 'icon' => 'phone', 'match' => fn ($l) => $is($l, ['play.google', 'android'])],
        'ios' => ['sub' => 'iPhone and iPad', 'icon' => 'phone', 'match' => fn ($l) => $is($l, ['apps.apple', 'app store', 'ios', 'iphone'])],
        'apple watch' => ['sub' => 'watchOS', 'icon' => 'watch', 'match' => fn ($l) => $is($l, ['apps.apple', 'watch'])],
        'wear os' => ['sub' => 'Smartwatch', 'icon' => 'watch', 'match' => fn ($l) => $is($l, ['play.google', 'wear'])],
        'windows' => ['sub' => 'Desktop app', 'icon' => 'desktop', 'match' => fn ($l) => $is($l, ['.exe', 'windows', 'microsoft'])],
        'macos' => ['sub' => 'Desktop app', 'icon' => 'desktop', 'match' => fn ($l) => $is($l, ['.dmg', 'macos', 'mac app'])],
        'web' => ['sub' => 'Any browser', 'icon' => 'web', 'match' => fn ($l) => ! $isStore($l) && ! $is($l, ['windows', 'macos', 'android', 'ios'])],
    ];
    $icons = [
        'phone' => '<rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
        'watch' => '<rect x="7" y="6" width="10" height="12" rx="3"/><path d="M9 6l.6-3h4.8l.6 3M9 18l.6 3h4.8l.6-3"/>',
        'desktop' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
        'web' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/>',
    ];
    $actionLabel = function ($l) use ($is) {
        if ($is($l, ['.exe', '.dmg'])) return 'Download';
        if ($is($l, ['play.google'])) return 'Google Play';
        if ($is($l, ['apps.apple'])) return 'App Store';
        return $l['label'] ?? 'Open';
    };

    $used = [];
    $cards = collect($platforms ?? [])->filter()->unique()->values()->map(function ($name) use ($kinds, $links, &$used) {
        $kind = $kinds[strtolower($name)] ?? $kinds['web'];
        $matched = $links->filter($kind['match'])->values();
        foreach ($matched as $l) $used[] = $l['url'];
        return ['name' => $name, 'sub' => $kind['sub'], 'icon' => $kind['icon'], 'links' => $matched];
    });
    $extra = $links->reject(fn ($l) => in_array($l['url'], $used))->values();
    $cols = [1 => 'sm:grid-cols-1', 2 => 'sm:grid-cols-2', 3 => 'sm:grid-cols-3', 4 => 'sm:grid-cols-2 lg:grid-cols-4', 5 => 'sm:grid-cols-3 lg:grid-cols-5', 6 => 'sm:grid-cols-3 lg:grid-cols-6'][min($cards->count(), 6)] ?? 'sm:grid-cols-3';
@endphp

@if($cards->isNotEmpty())
<div {{ $attributes }}>
    <div class="mb-4 flex items-baseline justify-between gap-4">
        <h2 class="text-sm font-medium text-slate-900">Available on</h2>
        @if($extra->isNotEmpty())
        <div class="flex flex-wrap justify-end gap-x-4 gap-y-1 text-sm">
            @foreach($extra as $l)
            <a href="{{ $l['url'] }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-slate-900 transition-colors">{{ $l['label'] ?? 'Website' }} &nearr;</a>
            @endforeach
        </div>
        @endif
    </div>
    <ul class="grid grid-cols-2 {{ $cols }} gap-3">
        @foreach($cards as $card)
        <li class="hero-fade flex flex-col rounded-2xl border border-slate-200 bg-white p-4 transition-colors hover:border-slate-300" style="--d: {{ 120 + $loop->index * 60 }}ms">
            <div class="flex items-center gap-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-50 text-slate-500">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$card['icon']] !!}</svg>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-900 truncate">{{ $card['name'] }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $card['sub'] }}</p>
                </div>
            </div>
            <div class="mt-3 -mx-1.5 flex flex-col">
                @forelse($card['links'] as $l)
                <a href="{{ $l['url'] }}" target="_blank" rel="noopener noreferrer" class="group flex items-center justify-between gap-2 rounded-lg px-1.5 py-1.5 text-[13px] font-medium text-slate-900 transition-colors hover:bg-slate-50">
                    <span class="truncate">{{ $actionLabel($l) }}</span>
                    <svg class="w-3 h-3 shrink-0 text-slate-400 transition-all group-hover:text-slate-900 group-hover:-translate-y-px group-hover:translate-x-px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
                @empty
                @if($upcoming)
                <span class="px-1.5 py-1.5 text-[13px] text-slate-400">Coming soon</span>
                @else
                <a href="/contact" class="group flex items-center justify-between gap-2 rounded-lg px-1.5 py-1.5 text-[13px] text-slate-500 transition-colors hover:bg-slate-50 hover:text-slate-900">
                    <span>Ask us</span>
                    <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                @endif
                @endforelse
            </div>
        </li>
        @endforeach
    </ul>
</div>
@endif
