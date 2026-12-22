@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-14 text-white sm:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <x-section-heading eyebrow="Sarana Akademik" title="Fasilitas Kampus" description="Ruang belajar, riset, dan kolaborasi untuk mendukung pengalaman akademik yang bermakna." :dark="true" />
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-12 sm:py-16 lg:px-8">
    <div class="grid gap-6 md:grid-cols-2">
        @forelse ($facilities as $facility)
            <article class="overflow-hidden rounded-md border border-line bg-white">
                <img src="{{ $facility->image_path ? Storage::disk(config('portal.upload_disk'))->url($facility->image_path) : asset('images/facility-lab.png') }}" alt="{{ $facility->name }}" class="h-60 w-full object-cover sm:h-72" loading="lazy">
                <div class="p-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-secondary">Fasilitas Kampus</span>
                    <h2 class="mt-2 font-display text-2xl font-bold text-primary">{{ $facility->name }}</h2>
                    <p class="mt-3 leading-7 text-muted">{{ $facility->description }}</p>
                </div>
            </article>
        @empty
            <p class="rounded-md border border-line bg-white p-6 text-sm text-muted md:col-span-2">Informasi fasilitas kampus akan segera tersedia.</p>
        @endforelse
    </div>
</section>
@endsection
