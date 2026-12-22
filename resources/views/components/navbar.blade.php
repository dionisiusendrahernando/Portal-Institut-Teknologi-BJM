<div class="hidden bg-primary text-white sm:block">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-2 text-xs text-on-primary-container lg:px-8">
        <p>Institut Teknologi Banjarmasin · Banjarmasin, Kalimantan Selatan</p>
        <a class="transition hover:text-gold" href="mailto:humas@itbanjarmasin.ac.id">humas@itbanjarmasin.ac.id</a>
    </div>
</div>
<header class="sticky top-0 z-40 border-b border-line/70 bg-white" x-data="{ open: false }">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3.5 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="Beranda Institut Teknologi Banjarmasin">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded border-b-4 border-gold bg-primary font-display text-sm font-bold tracking-wide text-white">ITB</span>
            <span class="min-w-0">
                <span class="block truncate font-display text-base font-bold leading-tight text-primary sm:text-lg">Institut Teknologi Banjarmasin</span>
                <span class="hidden text-xs text-muted sm:block">Unggul dalam Sains, Rekayasa &amp; Inovasi Lahan Basah</span>
            </span>
        </a>

        <nav class="hidden items-center gap-5 lg:flex" aria-label="Navigasi utama">
            <a class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link {{ request()->routeIs('vision-mission') ? 'nav-link-active' : '' }}" href="{{ route('vision-mission') }}">Visi-Misi</a>
            <a class="nav-link {{ request()->routeIs('programs.*') ? 'nav-link-active' : '' }}" href="{{ route('programs.index') }}">Program Studi</a>
            <a class="nav-link {{ request()->routeIs('facilities.*') ? 'nav-link-active' : '' }}" href="{{ route('facilities.index') }}">Fasilitas</a>
            <a class="nav-link {{ request()->routeIs('news.*') ? 'nav-link-active' : '' }}" href="{{ route('news.index') }}">Berita</a>
            <a class="nav-link {{ request()->routeIs('publications.*') ? 'nav-link-active' : '' }}" href="{{ route('publications.index') }}">Publikasi</a>
            <a class="nav-link {{ request()->routeIs('lecturers.*') ? 'nav-link-active' : '' }}" href="{{ route('lecturers.index') }}">Dosen</a>
        </nav>

        <a href="{{ route('programs.index') }}" class="hidden shrink-0 rounded bg-gold px-4 py-2.5 text-sm font-semibold text-on-gold transition duration-150 hover:bg-amber-300 lg:inline-flex">Kenali Kampus</a>
        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded border border-line text-primary transition hover:bg-surface-low lg:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-navigation" aria-label="Buka menu navigasi">
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-cloak x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <nav id="mobile-navigation" x-cloak x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" @keydown.escape.window="open = false" class="border-t border-line bg-white px-5 py-3 lg:hidden" aria-label="Navigasi mobile">
        <div class="mx-auto flex max-w-7xl flex-col">
            <a @click="open = false" class="mobile-nav-link" href="{{ route('home') }}">Beranda</a>
            <a @click="open = false" class="mobile-nav-link" href="{{ route('vision-mission') }}">Visi-Misi</a>
            <a @click="open = false" class="mobile-nav-link" href="{{ route('programs.index') }}">Program Studi</a>
            <a @click="open = false" class="mobile-nav-link" href="{{ route('facilities.index') }}">Fasilitas</a>
            <a @click="open = false" class="mobile-nav-link" href="{{ route('news.index') }}">Berita</a>
            <a @click="open = false" class="mobile-nav-link" href="{{ route('publications.index') }}">Publikasi &amp; Riset</a>
            <a @click="open = false" class="mobile-nav-link" href="{{ route('lecturers.index') }}">Profil Dosen</a>
        </div>
    </nav>
</header>
