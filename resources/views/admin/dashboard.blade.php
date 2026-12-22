@extends('admin.layout')

@section('title', 'Dasbor Pengelola — Portal ITBanjarmasin')

@section('admin-content')
<section class="bg-primary py-10 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 sm:flex-row sm:items-end sm:justify-between lg:px-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-gold">Panel pengelola</p>
            <h1 class="mt-2 font-display text-3xl font-bold">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-sm text-on-primary-container">Akses Anda: {{ ucfirst(auth()->user()->role) }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded border border-white/30 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Keluar</button>
        </form>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-10 lg:px-8">
    <div class="mb-6"><p class="text-xs font-bold uppercase tracking-wider text-secondary">Ringkasan portal</p><h2 class="mt-1 font-display text-2xl font-bold text-primary">Konten tersimpan</h2></div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($modules as $module)
            <a href="{{ route($module['route']) }}" class="rounded-md border border-line bg-white p-5 transition hover:border-primary">
                <p class="text-sm font-semibold text-muted">{{ $module['label'] }}</p>
                <p class="mt-2 font-display text-3xl font-bold text-primary">{{ $module['count'] }}</p>
            </a>
        @endforeach
    </div>
</section>
@endsection
