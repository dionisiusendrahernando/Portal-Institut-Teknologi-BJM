@extends('layouts.app')

@section('title', 'Pengelolaan Pengguna — Portal ITBanjarmasin')

@section('content')
<section class="mx-auto max-w-7xl px-5 py-10 lg:px-8">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-primary hover:underline">← Kembali ke dasbor</a>
    <div class="mt-5 rounded-md border border-line bg-white p-6 sm:p-8">
        <p class="text-xs font-bold uppercase tracking-wider text-secondary">Akses admin</p>
        <h1 class="mt-2 font-display text-2xl font-bold text-primary">Pengelolaan Pengguna</h1>
        <p class="mt-3 text-sm leading-6 text-muted">Halaman ini hanya dapat diakses oleh admin. Fitur pengelolaan pengguna akan dibuat pada tahap CRUD.</p>
    </div>
</section>
@endsection
