@props(['item'])
<a href="{{ route('news.show', $item->slug) }}" class="group flex h-full flex-col overflow-hidden rounded-md border border-line/80 bg-white transition duration-150 hover:-translate-y-0.5 hover:border-primary">
    <img src="{{ $item->image_path ? Storage::disk(config('portal.upload_disk'))->url($item->image_path) : asset('images/news-river.png') }}" alt="{{ $item->title }}" class="h-52 w-full object-cover" loading="lazy">
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-3">
            <span class="rounded-full bg-primary-container px-2.5 py-1 text-[11px] font-semibold text-on-primary-container">{{ $item->category ?: ($item->post_type === 'announcement' ? 'Pengumuman' : 'Berita') }}</span>
            <time class="shrink-0 text-xs text-muted">{{ $item->published_at?->format('d M Y') }}</time>
        </div>
        <h3 class="mt-4 font-display text-lg font-bold leading-snug text-ink transition group-hover:text-primary">{{ $item->title }}</h3>
        <p class="mt-2 flex-1 text-sm leading-6 text-muted">{{ $item->excerpt }}</p>
        <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-primary">Baca berita <span aria-hidden="true">→</span></span>
    </div>
</a>
