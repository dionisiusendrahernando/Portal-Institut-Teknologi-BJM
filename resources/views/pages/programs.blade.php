@extends('layouts.app')

@section('title', 'Program Studi — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-14 text-white sm:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <x-section-heading eyebrow="Pendidikan" title="Program Studi" description="Pilih bidang keilmuan dan tumbuh menjadi insan teknologi yang siap berkontribusi bagi masyarakat." :dark="true" />
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-12 sm:py-16 lg:px-8">
    <div class="grid gap-5 md:grid-cols-2">
        @forelse ($programs as $program)
            <article class="group rounded-md border border-line bg-white p-6 transition hover:border-primary sm:p-8">
                <div class="flex items-start justify-between gap-4"><span class="flex h-12 w-12 items-center justify-center rounded bg-primary font-mono text-sm text-gold">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="rounded-full bg-surface-low px-3 py-1 text-xs font-semibold text-secondary">{{ $program->degree }}</span></div>
                <h2 class="mt-6 font-display text-2xl font-bold text-primary">{{ $program->name }}</h2>
                <p class="mt-3 max-w-xl leading-7 text-muted">{{ $program->description }}</p>
                @if ($program->accreditation)<p class="mt-4 text-xs font-semibold text-secondary">Akreditasi: {{ $program->accreditation }}</p>@endif
                <div class="mt-6 flex items-center justify-between border-t border-line pt-4"><span class="text-sm text-muted">Pendidikan berbasis ilmu dan praktik</span><span class="font-semibold text-primary" aria-hidden="true">↗</span></div>
            </article>
        @empty
            <p class="rounded-md border border-line bg-white p-6 text-sm text-muted md:col-span-2">Informasi program studi akan segera tersedia.</p>
        @endforelse
    </div>
    <div class="mt-10 rounded-md bg-surface-low p-6 sm:flex sm:items-center sm:justify-between sm:gap-6">
        <div><h2 class="font-display text-xl font-bold text-primary">Kenali arah pendidikan kami</h2><p class="mt-1 text-sm leading-6 text-muted">Pelajari tujuan dan nilai yang mendasari pengembangan institut.</p></div>
        <a href="{{ route('vision-mission') }}" class="mt-4 inline-flex rounded bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-container sm:mt-0">Baca Visi dan Misi</a>
    </div>
</section>
@endsection
