@props(['faqs', 'title' => 'Questions', 'limit' => 5])
@if($faqs->isNotEmpty())
<section class="pb-16 md:pb-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_2fr] gap-8">
        <div data-reveal>
            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h2>
            <p class="mt-2 text-sm text-slate-500">Something else? <a href="/contact" class="text-slate-900 underline underline-offset-4 decoration-slate-300 hover:decoration-slate-900">Ask us</a>.</p>
        </div>
        <div class="divide-y divide-slate-100 border-y border-slate-100" x-data="{ open: null }" data-reveal>
            @foreach($faqs->take($limit) as $faq)
            <div>
                <button type="button" @click="open = open === {{ $loop->index }} ? null : {{ $loop->index }}" class="flex w-full items-center justify-between gap-4 py-4 text-left">
                    <span class="text-sm font-medium text-slate-900">{{ $faq->question }}</span>
                    <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-300" :class="open === {{ $loop->index }} && 'rotate-45 text-slate-900'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                </button>
                <div x-show="open === {{ $loop->index }}" x-collapse x-cloak>
                    <p class="pb-4 pr-8 text-sm leading-relaxed text-slate-500">{{ $faq->answer }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
