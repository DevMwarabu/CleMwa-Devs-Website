<x-layouts.app>
    <div class="relative pt-32 pb-20 min-h-screen bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6 tracking-tight">Request a Quote</h1>
                <p class="text-xl text-slate-500">Select a project type below to get a detailed estimate for your enterprise requirements.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($quoteProjects as $project)
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="h-48 w-full bg-slate-100 relative overflow-hidden flex items-center justify-center">
                        @if($project->image_url)
                        <div class="absolute inset-0 bg-[url('{{ $project->image_url }}')] bg-cover bg-center"></div>
                        @else
                        <h4 class="text-2xl font-bold text-slate-400">{{ $project->subtitle }}</h4>
                        @endif
                    </div>
                    <div class="p-8 flex flex-col h-[calc(100%-12rem)]">
                        <h3 class="text-xl font-bold text-slate-900 mb-4">{{ $project->title }}</h3>
                        <p class="text-slate-500 mb-8 flex-grow">{{ $project->short_description ?: Str::limit(strip_tags((string) $project->description), 140) }}</p>

                        <a href="/contact?subject={{ Str::slug($project->subtitle) }}" class="w-full inline-flex justify-center items-center px-6 py-4 bg-{{ $project->color_theme }}-500 hover:bg-{{ $project->color_theme }}-600 text-white font-semibold rounded-md transition-colors">
                            Get Estimate
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-slate-500 text-lg">No projects currently require a quote.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
