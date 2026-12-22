<footer class="border-t-4 border-gold bg-primary text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="sm:col-span-2">
            <p class="font-display text-xl font-bold">Institut Teknologi Banjarmasin</p>
            <p class="mt-3 max-w-md text-sm leading-6 text-on-primary-container">Perguruan tinggi teknologi yang mendorong pendidikan, riset, dan inovasi untuk kemajuan Kalimantan dan Indonesia.</p>
            <p class="mt-4 text-sm text-gold">Terakreditasi Institusi Unggul · BAN-PT</p>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-gold">Jelajahi</h2>
            <ul class="mt-3 space-y-2 text-sm text-on-primary-container">
                <li><a class="transition hover:text-white" href="{{ route('vision-mission') }}">Visi dan Misi</a></li>
                <li><a class="transition hover:text-white" href="{{ route('programs.index') }}">Program Studi</a></li>
                <li><a class="transition hover:text-white" href="{{ route('facilities.index') }}">Fasilitas Kampus</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-gold">Informasi</h2>
            <ul class="mt-3 space-y-2 text-sm text-on-primary-container">
                <li><a class="transition hover:text-white" href="{{ route('news.index') }}">Berita Kampus</a></li>
                <li><a class="transition hover:text-white" href="{{ route('publications.index') }}">Publikasi dan Riset</a></li>
                <li><a class="transition hover:text-white" href="{{ route('lecturers.index') }}">Direktori Dosen</a></li>
                @foreach ($siteLinks as $siteLink)
                    <li><a class="transition hover:text-white" href="{{ $siteLink->url }}" target="_blank" rel="noopener">{{ $siteLink->label }}</a></li>
                @endforeach
                <li><a class="transition hover:text-white" href="mailto:humas@itbanjarmasin.ac.id">humas@itbanjarmasin.ac.id</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-4 text-xs text-on-primary-container sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <span>© {{ date('Y') }} Institut Teknologi Banjarmasin. Hak cipta dilindungi.</span>
            <span>Portal Resmi Institut Teknologi Banjarmasin</span>
        </div>
    </div>
</footer>
