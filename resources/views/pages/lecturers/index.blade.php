@extends('layouts.app')

@section('title', 'Profil Dosen — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-14 text-white sm:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8"><x-section-heading eyebrow="Sivitas Akademika" title="Profil Dosen" description="Kenali dosen dan bidang keahlian yang berkontribusi pada pendidikan serta riset kampus." :dark="true" /></div>
</section>
<section class="mx-auto max-w-7xl px-5 py-12 sm:py-16 lg:px-8">
    <div class="mb-7"><p class="text-xs font-bold uppercase tracking-wider text-secondary">Direktori akademik</p><h2 class="mt-1 font-display text-2xl font-bold text-primary">Dosen dan Peneliti</h2></div>
    @if ($lecturers->isNotEmpty())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($lecturers as $lecturer)
                <article class="overflow-hidden rounded-md border border-line bg-white">
                    <img src="{{ $lecturer->photo_path ? Storage::disk(config('portal.upload_disk'))->url($lecturer->photo_path) : asset('images/lecturer-rina.png') }}" alt="{{ $lecturer->name }}" class="h-56 w-full object-cover object-center" loading="lazy">
                    <div class="p-5">
                        <span class="text-xs font-semibold text-secondary">{{ $lecturer->position ?: 'Dosen' }}@if($lecturer->studyProgram) · {{ $lecturer->studyProgram->name }}@endif</span>
                        <h3 class="mt-2 font-display text-xl font-bold text-primary"><a href="{{ route('lecturers.show', $lecturer->slug) }}" class="hover:underline">{{ $lecturer->name }}</a></h3>
                        <p class="mt-3 text-sm leading-6 text-muted">{{ $lecturer->bio }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">@foreach (($lecturer->expertise ?? []) as $area)<span class="rounded bg-surface-low px-2.5 py-1 text-[11px] font-medium text-ink">{{ $area }}</span>@endforeach</div>
                        <a href="{{ route('lecturers.show', $lecturer->slug) }}" class="mt-5 inline-flex text-sm font-semibold text-primary hover:underline">Lihat profil <span class="ml-2">→</span></a>
                    </div>
                </article>
            @endforeach
        </div>
        @if ($lecturers->hasPages())<div class="mt-8">{{ $lecturers->links() }}</div>@endif
    @else
        <p class="rounded-md border border-line bg-white p-6 text-sm text-muted">Profil dosen akan segera tersedia.</p>
    @endif
</section>
@endsection
