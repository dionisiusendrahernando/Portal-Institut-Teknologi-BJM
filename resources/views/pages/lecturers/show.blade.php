@extends('layouts.app')

@section('title', $lecturer->name.' — Profil Dosen')

@section('content')
<section class="bg-primary py-10 text-white sm:py-12">
    <div class="mx-auto grid max-w-7xl gap-7 px-5 sm:grid-cols-[180px_1fr] sm:items-center lg:px-8">
        <img src="{{ $lecturer->photo_path ? Storage::disk(config('portal.upload_disk'))->url($lecturer->photo_path) : asset('images/lecturer-rina.png') }}" alt="{{ $lecturer->name }}" class="h-44 w-44 rounded-md border-2 border-gold object-cover">
        <div>
            <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-gold px-3 py-1 text-xs font-bold text-on-gold">{{ $lecturer->position ?: 'Dosen' }}</span><span class="text-xs text-on-primary-container">{{ $lecturer->studyProgram?->name }}</span></div>
            <h1 class="mt-3 font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $lecturer->name }}</h1>
            @if ($lecturer->academic_title)<p class="mt-2 text-sm text-on-primary-container">{{ $lecturer->academic_title }}</p>@endif
            @if ($lecturer->bio)<p class="mt-3 max-w-2xl leading-7 text-on-primary-container">{{ $lecturer->bio }}</p>@endif
            @if ($lecturer->email)<a href="mailto:{{ $lecturer->email }}" class="mt-4 inline-flex text-sm font-semibold text-gold hover:underline">{{ $lecturer->email }}</a>@endif
        </div>
    </div>
</section>
<section class="mx-auto grid max-w-7xl gap-6 px-5 py-10 sm:py-14 lg:grid-cols-12 lg:px-8">
    <aside class="space-y-5 lg:col-span-4">
        <div class="rounded-md border border-line bg-white p-5"><h2 class="border-b border-line pb-3 font-display text-lg font-bold text-primary">Bidang Kepakaran</h2><div class="mt-4 flex flex-wrap gap-2">@forelse (($lecturer->expertise ?? []) as $area)<span class="rounded bg-surface-low px-3 py-1.5 text-xs font-medium text-ink">{{ $area }}</span>@empty<span class="text-sm text-muted">Belum diisi</span>@endforelse</div></div>
        <div class="rounded-md border border-line bg-white p-5"><h2 class="border-b border-line pb-3 font-display text-lg font-bold text-primary">Riwayat Pendidikan</h2><ul class="mt-4 space-y-4">@forelse (($lecturer->education ?? []) as $education)<li class="text-sm leading-6 text-muted">{{ $education }}</li>@empty<li class="text-sm text-muted">Belum diisi</li>@endforelse</ul></div>
    </aside>
    <div class="lg:col-span-8">
        <div class="flex items-end justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Karya ilmiah</p><h2 class="mt-1 font-display text-2xl font-bold text-primary">Publikasi Pilihan</h2></div><a href="{{ route('publications.index') }}" class="shrink-0 text-sm font-semibold text-primary hover:underline">Semua publikasi →</a></div>
        <div class="mt-5 grid gap-4">@forelse ($publications as $item)<x-publication-card :item="$item" />@empty<div class="rounded-md border border-line bg-white p-6 text-sm text-muted">Publikasi belum tersedia.</div>@endforelse</div>
        @if ($publications->hasPages())<div class="mt-5">{{ $publications->links() }}</div>@endif
        <a href="{{ route('lecturers.index') }}" class="mt-7 inline-flex text-sm font-semibold text-primary hover:underline">← Kembali ke direktori dosen</a>
    </div>
</section>
@endsection
