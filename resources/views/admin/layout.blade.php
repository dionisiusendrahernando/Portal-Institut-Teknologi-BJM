@extends('layouts.app')

@section('content')
<div class="border-b border-line bg-white">
    <nav aria-label="Navigasi admin" class="mx-auto flex max-w-7xl gap-2 overflow-x-auto px-5 py-3 text-sm lg:px-8">
        <a href="{{ route('admin.dashboard') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Dasbor</a>
        @can('viewAny', App\Models\Post::class)<a href="{{ route('admin.posts.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Berita &amp; Pengumuman</a>@endcan
        @can('viewAny', App\Models\Publication::class)<a href="{{ route('admin.publications.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Publikasi</a>@endcan
        @can('viewAny', App\Models\HeroSlide::class)<a href="{{ route('admin.hero-slides.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Hero Slide</a>@endcan
        @can('viewAny', App\Models\Page::class)<a href="{{ route('admin.pages.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Halaman</a>@endcan
        @can('viewAny', App\Models\StudyProgram::class)<a href="{{ route('admin.study-programs.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Program Studi</a>@endcan
        @can('viewAny', App\Models\Facility::class)<a href="{{ route('admin.facilities.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Fasilitas</a>@endcan
        @can('viewAny', App\Models\SiteLink::class)<a href="{{ route('admin.site-links.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Tautan</a>@endcan
        @can('viewAny', App\Models\Researcher::class)<a href="{{ route('admin.researchers.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Dosen</a>@endcan
        @can('viewAny', App\Models\User::class)<a href="{{ route('admin.users.index') }}" class="shrink-0 rounded px-3 py-2 font-semibold text-primary hover:bg-surface-low">Pengguna</a>@endcan
    </nav>
</div>
@if (session('status'))
    <div class="mx-auto mt-5 max-w-7xl px-5 lg:px-8"><p class="rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p></div>
@endif
@yield('admin-content')
@endsection
