<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroSlideController extends ResourceController
{
    public function index(Request $request): View
    {
        return $this->indexView('Hero Slider', 'admin.hero-slides', HeroSlide::class, HeroSlide::query()->orderBy('sort_order')->paginate(10)->withQueryString(), [
            'title' => 'Judul',
            'sort_order' => 'Urutan',
            'is_active' => 'Status',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return $this->createView('Hero Slide', 'admin.hero-slides', HeroSlide::class, $this->fields());
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['image_path'] = $this->storeUpload($request->file('image'), 'hero-slides');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dibuat.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $this->authorize('update', $heroSlide);

        return $this->editView('Hero Slide', 'admin.hero-slides', HeroSlide::class, $heroSlide, $this->fields($heroSlide));
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['image_path'] = $this->storeUpload($request->file('image'), 'hero-slides', $heroSlide->image_path);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('delete', $heroSlide);
        $this->deleteUpload($heroSlide->image_path);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?HeroSlide $slide = null): array
    {
        return [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'value' => $slide?->title],
            ['name' => 'subtitle', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $slide?->subtitle],
            ['name' => 'image', 'label' => 'Gambar (maks. 2 MB)', 'type' => 'file', 'accept' => 'image/*', 'current_url' => $slide?->image_path ? Storage::disk(config('portal.upload_disk'))->url($slide->image_path) : null],
            ['name' => 'link_url', 'label' => 'URL tombol (opsional)', 'type' => 'url', 'value' => $slide?->link_url],
            ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'value' => $slide?->sort_order ?? 0],
            ['name' => 'is_active', 'label' => 'Aktif ditampilkan', 'type' => 'checkbox', 'value' => $slide?->is_active ?? true],
        ];
    }
}
