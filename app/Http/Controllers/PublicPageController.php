<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicPageController extends Controller
{
    public function home()
    {
        $slides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'eyebrow' => 'Sorotan Kampus',
                'title' => $slide->title,
                'description' => $slide->subtitle ?? '',
                'image' => $this->mediaUrl($slide->image_path, 'images/campus.png'),
                'alt' => $slide->title,
                'link' => $slide->link_url,
            ])
            ->values()
            ->all();

        if ($slides === []) {
            $slides = [[
                'eyebrow' => 'Institut Teknologi Banjarmasin',
                'title' => 'Teknologi untuk masa depan Kalimantan yang berkelanjutan.',
                'description' => 'Pendidikan, riset, dan inovasi untuk kemajuan Kalimantan.',
                'image' => asset('images/campus.png'),
                'alt' => 'Kawasan kampus Institut Teknologi Banjarmasin',
                'link' => null,
            ]];
        }

        return view('pages.home', [
            'slides' => $slides,
            'welcomePage' => Page::query()->where('page_type', 'greeting')->where('status', 'published')->first(),
            'news' => Post::published()->where('post_type', 'news')->latest('published_at')->take(3)->get(),
            'announcements' => Post::published()->where('post_type', 'announcement')->latest('published_at')->take(4)->get(),
            'publications' => Publication::published()->with(['researchers', 'studyProgram'])->latest('published_at')->take(3)->get(),
            'programs' => StudyProgram::query()->where('is_active', true)->orderBy('name')->take(3)->get(),
        ]);
    }

    public function visionMission()
    {
        $page = Page::query()->where('page_type', 'vision_mission')->where('status', 'published')->firstOrFail();

        return view('pages.vision-mission', compact('page'));
    }

    public function programs()
    {
        return view('pages.programs', [
            'programs' => StudyProgram::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function facilities()
    {
        return view('pages.facilities', [
            'facilities' => Facility::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function newsIndex(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $news = Post::published()
            ->whereIn('post_type', ['news', 'announcement'])
            ->when($term !== '', fn (Builder $query) => $query->where(function (Builder $match) use ($term) {
                $match->whereLike('title', '%'.$term.'%')
                    ->orWhereLike('excerpt', '%'.$term.'%')
                    ->orWhereLike('category', '%'.$term.'%');
            }))
            ->when(in_array($type, ['news', 'announcement'], true), fn (Builder $query) => $query->where('post_type', $type))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('pages.news.index', compact('news', 'term', 'type'));
    }

    public function newsShow(string $slug)
    {
        $article = Post::published()
            ->whereIn('post_type', ['news', 'announcement'])
            ->where('slug', $slug)
            ->firstOrFail();
        $related = Post::published()
            ->where('post_type', $article->post_type)
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('pages.news.show', compact('article', 'related'));
    }

    public function publicationsIndex(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $year = (string) $request->query('year', '');
        $program = (string) $request->query('program', '');

        $query = Publication::published()->with(['researchers', 'studyProgram']);
        $query->when($term !== '', fn (Builder $publications) => $publications->where(function (Builder $match) use ($term) {
            $pattern = '%'.$term.'%';
            $match->whereLike('title', $pattern)
                ->orWhereLike('abstract', $pattern)
                ->orWhereHas('researchers', fn (Builder $researchers) => $researchers->whereLike('researchers.name', $pattern));
        }));
        $query->when($type !== '', fn (Builder $publications) => $publications->where('type', $type));
        $query->when($year !== '' && ctype_digit($year), fn (Builder $publications) => $publications->where('year', (int) $year));
        $query->when($program !== '' && ctype_digit($program), fn (Builder $publications) => $publications->where('study_program_id', (int) $program));

        $publications = $query->orderByDesc('year')->orderByDesc('published_at')->paginate(10)->withQueryString();

        return view('pages.publications.index', [
            'publications' => $publications,
            'term' => $term,
            'selectedType' => $type,
            'selectedYear' => $year,
            'selectedProgram' => $program,
            'types' => Publication::published()->select('type')->distinct()->orderBy('type')->pluck('type'),
            'years' => Publication::published()->select('year')->distinct()->orderByDesc('year')->pluck('year'),
            'programs' => StudyProgram::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function publicationShow(string $slug)
    {
        $publication = Publication::published()
            ->with(['researchers', 'studyProgram'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.publications.show', compact('publication'));
    }

    public function lecturersIndex()
    {
        $lecturers = Researcher::query()
            ->where('is_active', true)
            ->with('studyProgram')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.lecturers.index', compact('lecturers'));
    }

    public function lecturerShow(string $slug)
    {
        $lecturer = Researcher::query()
            ->where('is_active', true)
            ->with('studyProgram')
            ->where('slug', $slug)
            ->firstOrFail();
        $publications = $lecturer->publications()
            ->published()
            ->with(['researchers', 'studyProgram'])
            ->orderByDesc('year')
            ->paginate(10)
            ->withQueryString();

        return view('pages.lecturers.show', compact('lecturer', 'publications'));
    }

    private function mediaUrl(?string $path, string $fallback): string
    {
        if ($path === null || $path === '') {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(config('portal.upload_disk'))->url($path);
    }
}
