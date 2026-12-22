@extends('layouts.app')

@section('title', 'Publikasi dan Riset — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-12 text-white sm:py-14">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <x-section-heading eyebrow="Repositori Ilmiah" title="Publikasi dan Riset" description="Telusuri karya ilmiah dosen berdasarkan kata kunci, jenis publikasi, tahun, dan program studi." :dark="true" />
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-10 sm:py-14 lg:px-8">
    <form action="{{ route('publications.index') }}" method="GET" class="grid gap-3 rounded-md border border-line bg-white p-4 sm:grid-cols-2 lg:grid-cols-5 lg:p-5">
        <div class="sm:col-span-2 lg:col-span-2"><label for="publication-query" class="mb-1.5 block text-xs font-semibold text-ink">Kata kunci</label><input id="publication-query" type="search" name="q" value="{{ $term }}" placeholder="Judul, abstrak, atau nama dosen" class="w-full rounded border border-line px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"></div>
        <div><label for="publication-type" class="mb-1.5 block text-xs font-semibold text-ink">Jenis</label><select id="publication-type" name="type" class="w-full rounded border border-line bg-white px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"><option value="">Semua jenis</option>@foreach ($types as $type)<option value="{{ $type }}" @selected($selectedType === $type)>{{ $type }}</option>@endforeach</select></div>
        <div><label for="publication-year" class="mb-1.5 block text-xs font-semibold text-ink">Tahun</label><select id="publication-year" name="year" class="w-full rounded border border-line bg-white px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"><option value="">Semua tahun</option>@foreach ($years as $year)<option value="{{ $year }}" @selected($selectedYear === (string) $year)>{{ $year }}</option>@endforeach</select></div>
        <div><label for="publication-program" class="mb-1.5 block text-xs font-semibold text-ink">Program studi</label><select id="publication-program" name="program" class="w-full rounded border border-line bg-white px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"><option value="">Semua program</option>@foreach ($programs as $id => $program)<option value="{{ $id }}" @selected($selectedProgram === (string) $id)>{{ $program }}</option>@endforeach</select></div>
        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-5"><button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-container">Terapkan Filter</button><a href="{{ route('publications.index') }}" class="rounded border border-line px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-surface-low">Atur Ulang</a></div>
    </form>

    <div class="mb-6 mt-9 flex flex-wrap items-end justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Koleksi ilmiah</p><h2 class="mt-1 font-display text-2xl font-bold text-primary">Publikasi Dosen</h2></div><p class="text-sm text-muted">{{ $publications->total() }} publikasi ditemukan</p></div>
    @if ($publications->isNotEmpty())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">@foreach ($publications as $item)<x-publication-card :item="$item" />@endforeach</div>
        @if ($publications->hasPages())<div class="mt-8 lg:col-span-3">{{ $publications->links() }}</div>@endif
    @else
        <div class="rounded-md border border-line bg-white px-6 py-12 text-center"><p class="font-display text-xl font-bold text-primary">Publikasi tidak ditemukan</p><p class="mt-2 text-sm text-muted">Ubah kata kunci atau kombinasi filter untuk melihat hasil lain.</p></div>
    @endif
</section>
@endsection
