@extends('layouts.app')

@section('title', 'Visi dan Misi — Institut Teknologi Banjarmasin')

@section('content')
<section class="bg-primary py-14 text-white sm:py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <x-section-heading eyebrow="Tentang Kami" title="Visi dan Misi" description="Landasan dan arah pengembangan Institut Teknologi Banjarmasin." :dark="true" />
    </div>
</section>
<section class="mx-auto grid max-w-7xl gap-6 px-5 py-12 sm:py-16 lg:grid-cols-5 lg:px-8">
    <article class="rounded-md border border-line bg-white p-7 lg:col-span-2">
        <span class="inline-flex h-11 w-11 items-center justify-center rounded bg-gold font-display text-lg font-bold text-on-gold">01</span>
        <p class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-secondary">Visi</p>
        <h2 class="mt-3 font-display text-2xl font-bold leading-snug text-primary">Menjadi institut teknologi unggul yang berkontribusi bagi pembangunan berkelanjutan di Kalimantan.</h2>
    </article>
    <article class="rounded-md border border-line bg-white p-7 lg:col-span-3">
        <span class="inline-flex h-11 w-11 items-center justify-center rounded bg-primary text-lg font-bold text-white">02</span>
        <p class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-secondary">Misi</p>
        <ol class="mt-4 space-y-4">
            <li class="flex gap-4"><span class="font-mono text-sm font-bold text-secondary">01</span><p class="text-base leading-7 text-muted">Menyelenggarakan pendidikan tinggi teknologi yang bermutu, adaptif, dan berorientasi pada kebutuhan masyarakat.</p></li>
            <li class="flex gap-4"><span class="font-mono text-sm font-bold text-secondary">02</span><p class="text-base leading-7 text-muted">Mengembangkan penelitian dan inovasi yang relevan dengan potensi lahan basah, wilayah pesisir, dan pembangunan berkelanjutan.</p></li>
            <li class="flex gap-4"><span class="font-mono text-sm font-bold text-secondary">03</span><p class="text-base leading-7 text-muted">Melaksanakan pengabdian kepada masyarakat melalui pemanfaatan ilmu pengetahuan dan teknologi.</p></li>
            <li class="flex gap-4"><span class="font-mono text-sm font-bold text-secondary">04</span><p class="text-base leading-7 text-muted">Membangun tata kelola institusi yang transparan serta kemitraan yang saling menguatkan.</p></li>
        </ol>
    </article>
</section>
<section class="border-y border-line/70 bg-surface-low">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 py-12 sm:grid-cols-3 lg:px-8">
        <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Nilai Kami</p><h2 class="mt-2 font-display text-xl font-bold text-primary">Integritas</h2><p class="mt-2 text-sm leading-6 text-muted">Menjunjung kejujuran, tanggung jawab, dan keterbukaan dalam setiap karya.</p></div>
        <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Nilai Kami</p><h2 class="mt-2 font-display text-xl font-bold text-primary">Kolaborasi</h2><p class="mt-2 text-sm leading-6 text-muted">Bekerja bersama lintas keahlian untuk menghasilkan manfaat yang lebih luas.</p></div>
        <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Nilai Kami</p><h2 class="mt-2 font-display text-xl font-bold text-primary">Inovasi</h2><p class="mt-2 text-sm leading-6 text-muted">Terbuka pada gagasan baru dan pemanfaatan teknologi secara bertanggung jawab.</p></div>
    </div>
</section>
@endsection
