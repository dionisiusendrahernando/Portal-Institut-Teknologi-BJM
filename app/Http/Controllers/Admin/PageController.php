<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends ResourceController
{
    public function index(Request $request): View
    {
        return $this->indexView('Halaman Informasi', 'admin.pages', Page::class, Page::query()->orderBy('page_type')->paginate(10)->withQueryString(), [
            'page_type' => 'Jenis halaman',
            'title' => 'Judul',
            'status' => 'Status',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return $this->createView('Halaman Informasi', 'admin.pages', Page::class, $this->fields());
    }

    public function store(PageRequest $request): RedirectResponse
    {
        Page::query()->create($request->validated());

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dibuat.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return $this->editView('Halaman Informasi', 'admin.pages', Page::class, $page, $this->fields($page));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $page->update($request->validated());

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?Page $page = null): array
    {
        return [
            ['name' => 'page_type', 'label' => 'Jenis halaman', 'type' => 'select', 'required' => true, 'value' => $page?->page_type, 'options' => ['greeting' => 'Sambutan pimpinan', 'vision_mission' => 'Visi dan misi']],
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'value' => $page?->title],
            ['name' => 'content', 'label' => 'Isi halaman', 'type' => 'textarea', 'required' => true, 'value' => $page?->content, 'rows' => 12],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'value' => $page?->status ?? 'draft', 'options' => ['draft' => 'Draf', 'published' => 'Terbit']],
        ];
    }
}
