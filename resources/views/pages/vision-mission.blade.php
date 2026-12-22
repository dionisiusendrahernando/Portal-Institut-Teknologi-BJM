@extends('layouts.app')

@section('title', $page->title.' — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-14 text-white sm:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <x-section-heading eyebrow="Tentang Kami" :title="$page->title" description="Landasan dan arah pengembangan Institut Teknologi Banjarmasin." :dark="true" />
    </div>
</section>
<section class="mx-auto max-w-4xl px-5 py-12 sm:py-16 lg:px-8">
    <article class="rounded-md border border-line bg-white p-6 sm:p-9">
        <div class="whitespace-pre-line text-base leading-8 text-muted">{{ $page->content }}</div>
    </article>
</section>
@endsection
