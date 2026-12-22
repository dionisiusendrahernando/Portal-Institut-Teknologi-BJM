<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends ResourceController
{
    public function index(Request $request): View
    {
        return $this->indexView('Tautan Situs', 'admin.site-links', SiteLink::class, SiteLink::query()->orderBy('link_group')->orderBy('sort_order')->paginate(10)->withQueryString(), [
            'label' => 'Nama tautan',
            'url' => 'Alamat',
            'link_group' => 'Kelompok',
            'is_active' => 'Status',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return $this->createView('Tautan Situs', 'admin.site-links', SiteLink::class, $this->fields());
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        SiteLink::query()->create($data);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dibuat.');
    }

    public function edit(SiteLink $siteLink): View
    {
        $this->authorize('update', $siteLink);

        return $this->editView('Tautan Situs', 'admin.site-links', SiteLink::class, $siteLink, $this->fields($siteLink));
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $siteLink->update($data);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('delete', $siteLink);
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?SiteLink $link = null): array
    {
        return [
            ['name' => 'label', 'label' => 'Nama tautan', 'type' => 'text', 'required' => true, 'value' => $link?->label],
            ['name' => 'url', 'label' => 'URL (HTTP/HTTPS)', 'type' => 'url', 'required' => true, 'value' => $link?->url],
            ['name' => 'link_group', 'label' => 'Kelompok', 'type' => 'text', 'required' => true, 'value' => $link?->link_group ?? 'footer'],
            ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'value' => $link?->sort_order ?? 0],
            ['name' => 'is_active', 'label' => 'Aktif ditampilkan', 'type' => 'checkbox', 'value' => $link?->is_active ?? true],
        ];
    }
}
