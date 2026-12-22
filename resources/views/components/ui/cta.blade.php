@props(['title' => 'Have a project in mind?', 'text' => "Tell us what you need and we'll take it from there.", 'href' => '/quote', 'label' => 'Request a quote'])
<section class="pb-20 md:pb-24">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
        <div class="relative overflow-hidden flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 rounded-2xl bg-slate-900 px-6 py-7 md:px-8">
            <div class="pointer-events-none absolute inset-0 opacity-[0.15] [background-image:radial-gradient(circle_at_1px_1px,white_1px,transparent_0)] [background-size:18px_18px] [mask-image:linear-gradient(to_left,black,transparent_70%)]" aria-hidden="true"></div>
            <div class="relative">
                <h2 class="text-lg md:text-xl font-semibold tracking-tight text-white">{{ $title }}</h2>
                <p class="mt-1 text-sm text-slate-400">{{ $text }}</p>
            </div>
            <a href="{{ $href }}" class="group relative inline-flex shrink-0 items-center gap-2 h-10 px-5 rounded-full bg-white text-slate-900 text-sm font-medium hover:bg-slate-100 transition-colors">
                {{ $label }} <x-ui.arrow />
            </a>
        </div>
    </div>
</section>
