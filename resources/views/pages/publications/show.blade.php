@extends('layouts.app')

@section('title', $publication->title.' — Publikasi ITBanjarmasin')

@section('content')
<div class="mx-auto max-w-7xl px-5 py-8 lg:px-8">
    <nav aria-label="Breadcrumb" class="text-sm text-muted"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><span class="mx-2">/</span><a href="{{ route('publications.index') }}" class="hover:text-primary">Publikasi dan Riset</a><span class="mx-2">/</span><span class="text-primary">Detail</span></nav>
    <div class="mt-7 grid gap-6 lg:grid-cols-12 lg:items-start">
        <article class="rounded-md border border-line bg-white p-5 sm:p-8 lg:col-span-8">
            <div class="flex flex-wrap gap-2"><span class="rounded-full bg-primary-container px-3 py-1 text-xs font-semibold text-on-primary-container">{{ $publication->type }}</span><span class="rounded-full bg-gold px-3 py-1 text-xs font-semibold text-on-gold">{{ $publication->year }}</span></div>
            <h1 class="mt-5 font-display text-3xl font-bold leading-tight text-primary sm:text-4xl">{{ $publication->title }}</h1>
            <div class="mt-5 flex flex-wrap gap-2 border-b border-line pb-5">@foreach ($publication->researchers as $researcher)<a href="{{ route('lecturers.show', $researcher->slug) }}" class="rounded-full border border-line bg-surface-low px-3 py-1.5 text-sm font-medium text-primary">{{ $researcher->name }}</a>@endforeach</div>
            <section class="mt-6"><h2 class="font-display text-xl font-bold text-primary">Abstrak</h2><p class="mt-3 text-base leading-7 text-muted">{{ $publication->abstract }}</p></section>
            @if ($publication->keywords)
                <section class="mt-6"><h2 class="text-xs font-bold uppercase tracking-wider text-muted">Kata kunci</h2><div class="mt-3 flex flex-wrap gap-2">@foreach ($publication->keywords as $keyword)<span class="rounded bg-surface-low px-3 py-1.5 text-xs font-medium text-ink">{{ $keyword }}</span>@endforeach</div></section>
            @endif
            @if ($publication->file_path)<a href="{{ Storage::disk(config('portal.upload_disk'))->url($publication->file_path) }}" target="_blank" rel="noopener" class="mt-7 inline-flex rounded bg-primary px-4 py-2.5 text-sm font-semibold text-white">Unduh Naskah PDF</a>@endif
            <a href="{{ route('publications.index') }}" class="mt-8 block text-sm font-semibold text-primary hover:underline">← Kembali ke daftar publikasi</a>
        </article>
        <aside class="rounded-md border border-line bg-white p-5 sm:p-6 lg:col-span-4">
            <h2 class="border-b border-line pb-3 font-display text-lg font-bold text-primary">Metadata Publikasi</h2>
            <dl class="mt-4 space-y-4">
                <div><dt class="text-xs font-semibold text-muted">DOI</dt><dd class="mt-1 break-all font-mono text-xs text-primary">{{ $publication->doi ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold text-muted">Penerbit</dt><dd class="mt-1 text-sm text-ink">{{ $publication->publisher ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold text-muted">Tanggal Terbit</dt><dd class="mt-1 text-sm text-ink">{{ $publication->published_at?->format('d M Y') ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold text-muted">Program Studi</dt><dd class="mt-1 text-sm text-ink">{{ $publication->studyProgram?->name ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold text-muted">Jumlah Sitasi</dt><dd class="mt-1 text-sm text-ink">{{ number_format($publication->citation_count, 0, ',', '.') }}</dd></div>
            </dl>
        </aside>
    </div>
</div>
@endsection
