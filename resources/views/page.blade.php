<x-layouts.app>
    <x-slot name="title">{{ $page->title }} | CleMwa Developers</x-slot>
    <x-slot name="meta_description">{{ $page->meta_description }}</x-slot>

    <!-- Header -->
    <section class="pt-10 pb-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto text-center bg-white">
        <h1 class="text-4xl md:text-5xl font-semibold text-slate-900 mb-6 tracking-tight">{{ $page->title }}</h1>
    </section>

    <!-- Dynamic Content -->
    <section class="pb-24 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto bg-white">
        <div class="p-8 md:p-12 rounded-xl border border-slate-200 text-slate-600 leading-relaxed [&_a]:text-accent-600 [&_h2]:text-slate-900 [&_h2]:font-semibold [&_h3]:text-slate-900 [&_h3]:font-semibold [&_strong]:text-slate-800">
            {!! $page->content !!}
        </div>
    </section>
</x-layouts.app>
