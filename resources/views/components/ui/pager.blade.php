{{-- Pagination controls for an Alpine list that exposes page, pages and go(n). --}}
<nav x-show="pages > 1" x-cloak class="mt-8 flex items-center justify-center gap-1" aria-label="Pagination">
    <button type="button" @click="go(page - 1)" :disabled="page === 1" class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 text-slate-500 transition-colors hover:text-slate-900 hover:border-slate-300 disabled:opacity-40 disabled:pointer-events-none" aria-label="Previous page">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
    </button>
    <template x-for="n in pages" :key="n">
        <button type="button" @click="go(n)" x-text="n" :aria-current="n === page ? 'page' : null"
            :class="n === page ? 'bg-slate-900 text-white border-slate-900' : 'border-slate-200 text-slate-500 hover:text-slate-900 hover:border-slate-300'"
            class="h-9 min-w-9 px-3 rounded-full border text-xs font-medium tabular-nums transition-colors"></button>
    </template>
    <button type="button" @click="go(page + 1)" :disabled="page === pages" class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 text-slate-500 transition-colors hover:text-slate-900 hover:border-slate-300 disabled:opacity-40 disabled:pointer-events-none" aria-label="Next page">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
    </button>
</nav>
