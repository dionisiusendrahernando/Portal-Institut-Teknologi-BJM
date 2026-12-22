<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends ResourceController
{
    public function index(): View
    {
        $modules = [
            ['label' => 'Hero slide', 'route' => 'admin.hero-slides.index', 'model' => HeroSlide::class, 'count' => HeroSlide::query()->count()],
            ['label' => 'Halaman', 'route' => 'admin.pages.index', 'model' => Page::class, 'count' => Page::query()->count()],
            ['label' => 'Berita & pengumuman', 'route' => 'admin.posts.index', 'model' => Post::class, 'count' => Post::query()->count()],
            ['label' => 'Program studi', 'route' => 'admin.study-programs.index', 'model' => StudyProgram::class, 'count' => StudyProgram::query()->count()],
            ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'model' => Facility::class, 'count' => Facility::query()->count()],
            ['label' => 'Tautan', 'route' => 'admin.site-links.index', 'model' => SiteLink::class, 'count' => SiteLink::query()->count()],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'model' => User::class, 'count' => User::query()->count()],
            ['label' => 'Dosen / peneliti', 'route' => 'admin.researchers.index', 'model' => Researcher::class, 'count' => Researcher::query()->count()],
            ['label' => 'Publikasi', 'route' => 'admin.publications.index', 'model' => Publication::class, 'count' => Publication::query()->count()],
        ];

        return view('admin.dashboard', [
            'modules' => array_values(array_filter($modules, fn (array $module) => Gate::allows('viewAny', $module['model']))),
        ]);
    }
}
