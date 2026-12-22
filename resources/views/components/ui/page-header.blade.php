@props(['eyebrow' => null, 'title', 'subtitle' => null, 'center' => false])
@php $words = preg_split('/\s+/', trim(strip_tags($title))); @endphp
<section class="relative overflow-hidden">
    <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-10 md:pt-12 md:pb-12 {{ $center ? 'text-center' : '' }}">
        @if($eyebrow)
        <p class="hero-fade text-xs font-medium uppercase tracking-[0.2em] text-slate-400">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 text-3xl md:text-[44px] font-semibold tracking-tight text-slate-900 leading-[1.1] {{ $center ? 'max-w-3xl mx-auto' : 'max-w-3xl' }}">
            @foreach($words as $word)<span class="hero-word" style="--i: {{ $loop->index }}">{{ $word }}</span>{{ $loop->last ? '' : ' ' }}@endforeach
        </h1>
        @if($subtitle)
        <p class="hero-fade mt-4 text-base md:text-lg text-slate-500 leading-relaxed {{ $center ? 'max-w-xl mx-auto' : 'max-w-xl' }}" style="--d: 350ms">{{ $subtitle }}</p>
        @endif
        @if(trim($slot))
        <div class="hero-fade mt-7 flex flex-wrap items-center gap-2 {{ $center ? 'justify-center' : '' }}" style="--d: 480ms">{{ $slot }}</div>
        @endif
    </div>
</section>
