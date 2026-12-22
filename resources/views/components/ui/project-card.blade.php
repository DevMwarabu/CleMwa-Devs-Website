@props(['project'])
@php
    $src = fn ($path) => $path ? (Str::startsWith($path, ['http://', 'https://', '/']) ? $path : Storage::url($path)) : null;
@endphp
<a href="/projects/{{ $project->slug }}" {{ $attributes->merge(['class' => 'group flex flex-col h-full rounded-2xl border border-slate-200 bg-white overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-[0_16px_40px_-24px_rgba(15,23,42,0.35)]']) }}>
    <x-ui.preview :gallery="$project->gallery" :url="$project->live_url" :logo="$src($project->image_url)" :title="$project->title">
        @if($project->status === 'ongoing')
        <span class="absolute top-3 left-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-white/90 backdrop-blur border border-slate-200 px-2.5 py-1 text-[10px] font-medium text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>In development</span>
        @endif
    </x-ui.preview>
    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex items-center gap-3">
            @if($project->image_url)
            <span class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-xl border border-slate-200 bg-white">
                <img src="{{ $src($project->image_url) }}" alt="" class="h-full w-full object-contain" loading="lazy">
            </span>
            @endif
            <div class="min-w-0 flex-1">
                <h3 class="truncate text-sm font-semibold text-slate-900">{{ $project->title }}</h3>
                <p class="truncate text-xs text-slate-500">{{ collect([$project->project_type, $project->industry])->filter()->join(' · ') }}</p>
            </div>
            <span class="text-slate-300 group-hover:text-slate-900 transition-colors"><x-ui.arrow /></span>
        </div>
        @if($project->short_description)
        <p class="text-xs leading-relaxed text-slate-500 line-clamp-2">{{ $project->short_description }}</p>
        @endif
        <x-ui.platforms :platforms="$project->platforms" size="xs" class="mt-auto" />
    </div>
</a>
