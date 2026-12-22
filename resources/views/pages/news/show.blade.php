@extends('layouts.app')

@section('title', $article['title'].' — Berita ITBanjarmasin')

@section('content')
<div class="mx-auto max-w-7xl px-5 py-8 lg:px-8">
    <nav aria-label="Breadcrumb" class="text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a><span class="mx-2">/</span><span class="text-primary">Detail</span></nav>
    <article class="mx-auto mt-7 max-w-4xl">
        <div class="flex flex-wrap items-center gap-3"><span class="rounded-full bg-primary-container px-3 py-1 text-xs font-semibold text-on-primary-container">{{ $article['category'] }}</span><time class="text-sm text-muted">{{ $article['date'] }}</time></div>
        <h1 class="mt-5 font-display text-3xl font-bold leading-tight tracking-tight text-primary sm:text-4xl">{{ $article['title'] }}</h1>
        <p class="mt-4 text-lg leading-8 text-muted">{{ $article['excerpt'] }}</p>
        <figure class="mt-8 overflow-hidden rounded-md border border-line"><img src="{{ asset($article['image']) }}" alt="{{ $article['alt'] }}" class="max-h-[520px] w-full object-cover"><figcaption class="bg-white px-4 py-3 text-xs text-muted">Kegiatan akademik dan riset Institut Teknologi Banjarmasin.</figcaption></figure>
        <div class="prose prose-slate mt-8 max-w-none text-base leading-8 text-muted">
            <p>{{ $article['excerpt'] }} Kegiatan ini menjadi bagian dari komitmen Institut Teknologi Banjarmasin untuk mendorong pembelajaran dan riset yang berangkat dari kebutuhan masyarakat.</p>
            <p>Kolaborasi antara dosen, mahasiswa, dan mitra menjadi salah satu kekuatan dalam proses pengembangan gagasan. Hasilnya diharapkan dapat memberi manfaat nyata serta membuka ruang bagi pengembangan ilmu pengetahuan dan teknologi di Kalimantan.</p>
            <p>Institut Teknologi Banjarmasin terus mendukung lingkungan akademik yang terbuka, kolaboratif, dan bertanggung jawab. Informasi lebih lanjut mengenai kegiatan dan karya sivitas akademika dapat diikuti melalui portal resmi kampus.</p>
        </div>
        <a href="{{ route('news.index') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline"><span aria-hidden="true">←</span> Kembali ke daftar berita</a>
    </article>
</div>
<section class="border-t border-line/70 bg-surface-low">
    <div class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
        <div class="mb-6 flex items-end justify-between"><x-section-heading eyebrow="Baca juga" title="Berita lainnya" /><a href="{{ route('news.index') }}" class="text-sm font-bold text-primary hover:underline">Semua berita →</a></div>
        <div class="grid gap-5 md:grid-cols-2">@foreach ($related as $item)<x-news-card :item="$item" />@endforeach</div>
    </div>
</section>
@endsection
