@extends('layouts.app')

@section('title', $article->title.' — Berita ITBanjarmasin')

@section('content')
<div class="mx-auto max-w-7xl px-5 py-8 lg:px-8">
    <nav aria-label="Breadcrumb" class="text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a><span class="mx-2">/</span><span class="text-primary">Detail</span></nav>
    <article class="mx-auto mt-7 max-w-4xl">
        <div class="flex flex-wrap items-center gap-3"><span class="rounded-full bg-primary-container px-3 py-1 text-xs font-semibold text-on-primary-container">{{ $article->category ?: ($article->post_type === 'announcement' ? 'Pengumuman' : 'Berita') }}</span><time class="text-sm text-muted">{{ $article->published_at?->format('d M Y') }}</time></div>
        <h1 class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-primary sm:text-4xl">{{ $article->title }}</h1>
        <p class="mt-4 text-lg leading-8 text-muted">{{ $article->excerpt }}</p>
        @if ($article->image_path)
            <figure class="mt-8 overflow-hidden rounded-md border border-line"><img src="{{ Storage::disk(config('portal.upload_disk'))->url($article->image_path) }}" alt="{{ $article->title }}" class="max-h-[520px] w-full object-cover"><figcaption class="bg-white px-4 py-3 text-xs text-muted">{{ $article->title }}</figcaption></figure>
        @endif
        <div class="mt-8 whitespace-pre-line text-base leading-8 text-muted">{{ $article->body }}</div>
        <a href="{{ route('news.index') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline"><span aria-hidden="true">←</span> Kembali ke daftar berita</a>
    </article>
</div>
@if ($related->isNotEmpty())
    <section class="border-t border-line/70 bg-surface-low">
        <div class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
            <div class="mb-6 flex items-end justify-between"><x-section-heading eyebrow="Baca juga" title="Berita lainnya" /><a href="{{ route('news.index') }}" class="text-sm font-bold text-primary hover:underline">Semua berita →</a></div>
            <div class="grid gap-5 md:grid-cols-2">@foreach ($related as $item)<x-news-card :item="$item" />@endforeach</div>
        </div>
    </section>
@endif
@endsection
