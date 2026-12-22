{{--
    Card preview that matches the kind of app:
    phone screenshots get fanned phone frames, web and desktop screenshots get a browser window.
--}}
@props(['gallery' => [], 'url' => null, 'logo' => null, 'title' => ''])
@php
    $shots = array_values(array_filter(is_array($gallery) ? $gallery : []));
    $size = function ($u) {
        $path = parse_url($u, PHP_URL_PATH);
        if ($path && Str::startsWith($path, '/images/') && is_file(public_path($path))) {
            $s = @getimagesize(public_path($path));
            if ($s) return [$s[0], $s[1]];
        }
        return null;
    };
    $phones = array_values(array_filter($shots, fn ($u) => ($d = $size($u)) && $d[1] > $d[0] * 1.3));
    $wides = array_values(array_filter($shots, fn ($u) => ($d = $size($u)) && $d[0] >= $d[1]));
    $first = $shots[0] ?? null;
    $mode = ! $first ? 'logo' : ((($d = $size($first)) && $d[0] >= $d[1]) ? 'web' : (count($phones) ? 'phone' : 'web'));
    $host = $url ? preg_replace('/^www\./', '', parse_url($url, PHP_URL_HOST) ?? '') : null;
    if ($host && Str::contains($host, ['play.google', 'apple.com'])) $host = null;
@endphp
<div {{ $attributes->merge(['class' => 'relative aspect-[16/10] overflow-hidden border-b border-slate-100']) }}>
    @if($mode === 'phone')
        <div class="absolute inset-0 bg-gradient-to-b from-slate-100 to-slate-50"></div>
        <div class="dot-grid absolute inset-0 opacity-60"></div>
        <div class="absolute inset-x-0 top-6 bottom-0 flex items-start justify-center">
            @foreach(array_slice($phones, 0, 3) as $shot)
            @php $pos = [1 => 'z-10', 0 => '-mr-6 mt-6 -rotate-6 hidden sm:block', 2 => '-ml-6 mt-6 rotate-6 hidden sm:block']; $order = [0 => 1, 1 => 0, 2 => 2][$loop->index]; @endphp
            <div class="{{ count($phones) > 1 ? ($pos[$order] ?? '') : 'z-10' }} w-[30%] max-w-[120px] shrink-0 rounded-[18px] bg-slate-900 p-[3px] shadow-[0_18px_40px_-20px_rgba(15,23,42,0.6)] transition-transform duration-500 group-hover:-translate-y-1.5" style="order: {{ $order }}; transition-delay: {{ $loop->index * 50 }}ms">
                <div class="relative overflow-hidden rounded-[15px] bg-white aspect-[9/19.5]">
                    <img src="{{ $shot }}" alt="" loading="lazy" class="h-full w-full object-cover object-top">
                    <span class="absolute top-1 left-1/2 h-1.5 w-8 -translate-x-1/2 rounded-full bg-slate-900/90"></span>
                </div>
            </div>
            @endforeach
        </div>
    @elseif($mode === 'web')
        <div class="absolute inset-0 bg-gradient-to-br from-slate-100 to-slate-50"></div>
        <div class="absolute left-5 right-5 top-5 -bottom-2 sm:left-6 sm:right-6 sm:top-6 overflow-hidden rounded-t-xl border border-slate-200 bg-white shadow-[0_18px_40px_-24px_rgba(15,23,42,0.5)] transition-transform duration-500 group-hover:-translate-y-1">
            <div class="flex h-6 items-center gap-1 border-b border-slate-100 px-2.5">
                <span class="h-1.5 w-1.5 rounded-full bg-slate-200"></span><span class="h-1.5 w-1.5 rounded-full bg-slate-200"></span><span class="h-1.5 w-1.5 rounded-full bg-slate-200"></span>
                @if($host)<span class="ml-2 truncate rounded-full bg-slate-100 px-2 py-px text-[9px] text-slate-400">{{ $host }}</span>@endif
            </div>
            <img src="{{ $wides[0] ?? $first }}" alt="{{ $title }}" loading="lazy" class="h-[calc(100%-1.5rem)] w-full object-cover object-top">
        </div>
    @else
        <div class="absolute inset-0 bg-slate-50"></div>
        <div class="dot-grid absolute inset-0 opacity-60"></div>
        @if($logo)
        <div class="absolute inset-0 grid place-items-center">
            <img src="{{ $logo }}" alt="{{ $title }}" loading="lazy" class="h-20 w-20 rounded-[22%] border border-slate-200 bg-white object-contain transition-transform duration-500 group-hover:scale-105">
        </div>
        @endif
    @endif
    {{ $slot }}
</div>
