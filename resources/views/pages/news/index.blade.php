@extends('layouts.app')

@section('title', 'Berita Kampus — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-12 text-white sm:py-14">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <x-section-heading eyebrow="Warta dan Informasi Resmi" title="Berita Kampus" description="Liputan kegiatan akademik, capaian riset, dan informasi dari Institut Teknologi Banjarmasin." :dark="true" />
        <form action="{{ route('news.index') }}" method="GET" class="mt-7 grid max-w-3xl gap-2 sm:grid-cols-[1fr_200px_auto]">
            <label for="news-search" class="sr-only">Cari berita</label>
            <input id="news-search" type="search" name="q" value="{{ $term }}" placeholder="Cari berita atau pengumuman..." class="min-w-0 rounded border border-white/30 bg-white px-4 py-3 text-sm text-ink placeholder:text-muted focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/50">
            <label for="news-type" class="sr-only">Jenis informasi</label>
            <select id="news-type" name="type" class="rounded border border-white/30 bg-white px-3 py-3 text-sm text-ink focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/50"><option value="">Semua informasi</option><option value="news" @selected($type === 'news')>Berita</option><option value="announcement" @selected($type === 'announcement')>Pengumuman</option></select>
            <button type="submit" class="rounded bg-gold px-5 py-3 text-sm font-bold text-on-gold transition hover:bg-amber-300">Cari</button>
        </form>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-12 sm:py-16 lg:px-8">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
        <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Kabar terbaru</p><h2 class="mt-1 font-display text-2xl font-bold text-primary">{{ $term || $type ? 'Hasil Pencarian' : 'Semua Berita' }}</h2></div>
        <p class="text-sm text-muted">{{ $news->total() }} informasi ditemukan</p>
    </div>
    @if ($news->isNotEmpty())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($news as $item)
                <x-news-card :item="$item" />
            @endforeach
        </div>
        @if ($news->hasPages())<div class="mt-8">{{ $news->links() }}</div>@endif
    @else
        <div class="rounded-md border border-line bg-white px-6 py-12 text-center">
            <p class="font-display text-xl font-bold text-primary">Berita tidak ditemukan</p>
            <p class="mt-2 text-sm text-muted">Coba gunakan kata kunci yang berbeda.</p>
            <a href="{{ route('news.index') }}" class="mt-5 inline-flex font-semibold text-primary hover:underline">Tampilkan semua berita</a>
        </div>
    @endif
</section>
@endsection
