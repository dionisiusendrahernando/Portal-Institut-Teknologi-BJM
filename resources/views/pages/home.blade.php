@extends('layouts.app')

@section('title', 'Beranda — Institut Teknologi Banjarmasin')

@section('content')
<section class="relative isolate overflow-hidden bg-primary" x-data="{ active: 0, slides: @js($slides) }" aria-label="Sorotan kampus">
    <div class="absolute inset-0">
        <img :src="slides[active].image" :alt="slides[active].alt" class="h-full w-full object-cover opacity-45 transition duration-300">
        <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/45"></div>
    </div>
    <div class="relative mx-auto flex min-h-[530px] max-w-7xl flex-col justify-center px-5 py-16 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex rounded-full bg-gold px-3 py-1.5 text-xs font-bold tracking-wide text-on-gold" x-text="slides[active].eyebrow"></span>
            <h1 class="mt-5 max-w-3xl font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl" x-text="slides[active].title"></h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-on-primary-container sm:text-lg" x-text="slides[active].description"></p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a :href="slides[active].link || '{{ route('programs.index') }}'" class="inline-flex items-center gap-2 rounded bg-gold px-5 py-3 text-sm font-bold text-on-gold transition duration-150 hover:bg-amber-300">Jelajahi Program Studi <span aria-hidden="true">→</span></a>
                <a href="{{ route('publications.index') }}" class="inline-flex items-center rounded border border-white/40 px-5 py-3 text-sm font-semibold text-white transition duration-150 hover:bg-white/10">Lihat Riset Kami</a>
            </div>
        </div>
        <div class="mt-12 flex items-center justify-between border-t border-white/20 pt-5">
            <div class="flex items-center gap-2" role="tablist" aria-label="Pilih sorotan">
                <template x-for="(slide, index) in slides" :key="index">
                    <button type="button" @click="active = index" :aria-label="'Tampilkan sorotan ' + (index + 1)" :aria-selected="active === index" class="h-2.5 rounded-full transition-all" :class="active === index ? 'w-9 bg-gold' : 'w-2.5 bg-white/50 hover:bg-white'"></button>
                </template>
            </div>
            <div class="flex gap-2">
                <button type="button" @click="active = (active + slides.length - 1) % slides.length" aria-label="Sorotan sebelumnya" class="flex h-10 w-10 items-center justify-center rounded border border-white/30 text-white transition hover:bg-white/10">←</button>
                <button type="button" @click="active = (active + 1) % slides.length" aria-label="Sorotan berikutnya" class="flex h-10 w-10 items-center justify-center rounded border border-white/30 text-white transition hover:bg-white/10">→</button>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto grid max-w-7xl gap-8 px-5 py-14 lg:grid-cols-12 lg:items-center lg:px-8 lg:py-16">
    <div class="relative lg:col-span-5">
        <img src="{{ asset('images/leadership.png') }}" alt="Sambutan pimpinan Institut Teknologi Banjarmasin" class="h-72 w-full rounded-md border-b-4 border-gold object-cover object-center sm:h-96">
        <div class="absolute -bottom-4 right-4 rounded bg-white px-4 py-3 shadow-sm sm:right-6"><p class="font-display text-xl font-bold text-primary">Unggul &amp; berdampak</p><p class="text-xs text-muted">Pendidikan tinggi teknologi Banua</p></div>
    </div>
    <div class="lg:col-span-7 lg:pl-5">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-secondary">Sambutan Pimpinan</p>
        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-primary sm:text-4xl">{{ $welcomePage?->title ?? 'Bertumbuh bersama teknologi dan potensi Banua.' }}</h2>
        <div class="mt-5 space-y-4 text-base leading-7 text-muted">
            @if ($welcomePage)
                <p class="whitespace-pre-line">{{ $welcomePage->content }}</p>
            @else
                <p>Sambutan pimpinan akan ditampilkan setelah halaman sambutan diterbitkan oleh pengelola.</p>
            @endif
        </div>
        @if ($welcomePage)
            <p class="mt-4 font-semibold text-ink">Institut Teknologi Banjarmasin</p>
        @endif
    </div>
</section>

<section class="border-y border-line/60 bg-surface-low py-14 lg:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <x-section-heading eyebrow="Kabar Kampus" title="Berita dan Pengumuman" description="Ikuti kabar terbaru dari kegiatan akademik, riset, dan kehidupan kampus." />
            <a href="{{ route('news.index') }}" class="text-sm font-bold text-primary hover:underline">Semua berita <span aria-hidden="true">→</span></a>
        </div>
        <div class="grid gap-5 lg:grid-cols-12">
            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                @forelse ($news as $item)
                    <x-news-card :item="$item" />
                @empty
                    <div class="rounded-md border border-line bg-white p-6 text-sm text-muted sm:col-span-2">Belum ada berita yang diterbitkan.</div>
                @endforelse
            </div>
            <aside class="rounded-md border border-line/80 bg-white p-5 lg:col-span-4">
                <div class="flex items-center justify-between"><div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Informasi Penting</p><h2 class="mt-1 font-display text-xl font-bold text-primary">Pengumuman</h2></div><span class="text-2xl text-gold" aria-hidden="true">✳</span></div>
                <div class="mt-3 divide-y divide-line/70">
                    @forelse ($announcements as $announcement)
                        <a href="{{ route('news.show', $announcement->slug) }}" class="block py-4 first:pt-3 last:pb-0">
                            <time class="text-xs font-semibold text-secondary">{{ $announcement->published_at?->format('d M Y') }}</time>
                            <h3 class="mt-1 text-sm font-semibold leading-5 text-ink">{{ $announcement->title }}</h3>
                            <p class="mt-1 text-xs text-muted">{{ $announcement->excerpt }}</p>
                        </a>
                    @empty
                        <p class="py-4 text-sm text-muted">Belum ada pengumuman yang diterbitkan.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-14 lg:px-8 lg:py-16">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <x-section-heading eyebrow="Repositori Ilmiah" title="Publikasi dan Riset Terbaru" description="Karya ilmiah dosen yang tumbuh dari penelitian dan kolaborasi lintas bidang." />
        <a href="{{ route('publications.index') }}" class="text-sm font-bold text-primary hover:underline">Telusuri publikasi <span aria-hidden="true">→</span></a>
    </div>
    <div class="grid gap-5 lg:grid-cols-3">
        @forelse ($publications as $item)
            <x-publication-card :item="$item" />
        @empty
            <div class="rounded-md border border-line bg-white p-6 text-sm text-muted lg:col-span-3">Belum ada publikasi yang diterbitkan.</div>
        @endforelse
    </div>
</section>

<section class="bg-primary py-14 text-white lg:py-16" id="program-studi">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <x-section-heading eyebrow="Pendidikan" title="Temukan Ruang Belajarmu" description="Program studi yang memadukan fondasi keilmuan dengan persoalan nyata di masyarakat." :dark="true" />
            <a href="{{ route('programs.index') }}" class="text-sm font-bold text-gold hover:underline">Lihat semua program <span aria-hidden="true">→</span></a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($programs as $program)
                <a href="{{ route('programs.index') }}" class="group rounded-md border border-white/15 bg-white/5 p-5 transition hover:border-gold/70 hover:bg-white/10">
                    <span class="font-mono text-sm text-gold">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-5 font-display text-xl font-bold text-white">{{ $program->name }}</h3>
                    <p class="mt-2 text-sm leading-6 text-on-primary-container">{{ $program->description }}</p>
                    <span class="mt-5 inline-flex text-sm font-semibold text-gold">{{ $program->degree }} <span class="ml-2 transition group-hover:translate-x-1">→</span></span>
                </a>
            @empty
                <p class="text-sm text-on-primary-container md:col-span-3">Informasi program studi akan segera tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
