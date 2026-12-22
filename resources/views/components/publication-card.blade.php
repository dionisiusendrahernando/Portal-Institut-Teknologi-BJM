@props(['item'])
<article class="flex h-full flex-col rounded-md border border-line/80 bg-white p-5 transition duration-150 hover:border-primary sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <span class="rounded-full bg-primary-container px-2.5 py-1 text-[11px] font-semibold text-on-primary-container">{{ $item->type }}</span>
        <span class="font-mono text-xs font-medium text-muted">{{ $item->year }}</span>
    </div>
    <h3 class="mt-4 font-display text-lg font-bold leading-snug text-ink">
        <a href="{{ route('publications.show', $item->slug) }}" class="transition hover:text-primary">{{ $item->title }}</a>
    </h3>
    <p class="mt-3 text-sm leading-6 text-muted">{{ $item->researchers->pluck('name')->join(' · ') }}</p>
    <div class="mt-auto flex items-center justify-between gap-3 border-t border-line/70 pt-4">
        <span class="truncate font-mono text-[11px] text-muted">{{ $item->doi ? 'DOI '.$item->doi : ($item->studyProgram?->name ?? '') }}</span>
        <a href="{{ route('publications.show', $item->slug) }}" class="shrink-0 text-sm font-semibold text-primary hover:underline">Detail</a>
    </div>
</article>
