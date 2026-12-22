<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends ResourceController
{
    public function index(Request $request): View
    {
        return $this->indexView('Fasilitas', 'admin.facilities', Facility::class, Facility::query()->orderBy('sort_order')->paginate(10)->withQueryString(), [
            'name' => 'Nama',
            'sort_order' => 'Urutan',
            'is_active' => 'Status',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return $this->createView('Fasilitas', 'admin.facilities', Facility::class, $this->fields());
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['slug'] = UniqueSlug::make(Facility::class, $data['name']);
        $data['image_path'] = $this->storeUpload($request->file('image'), 'facilities');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return $this->editView('Fasilitas', 'admin.facilities', Facility::class, $facility, $this->fields($facility));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['slug'] = UniqueSlug::make(Facility::class, $data['name'], $facility->id);
        $data['image_path'] = $this->storeUpload($request->file('image'), 'facilities', $facility->image_path);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);
        $this->deleteUpload($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?Facility $facility = null): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama fasilitas', 'type' => 'text', 'required' => true, 'value' => $facility?->name],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $facility?->description],
            ['name' => 'image', 'label' => 'Gambar (maks. 2 MB)', 'type' => 'file', 'accept' => 'image/*', 'current_url' => $facility?->image_path ? Storage::disk(config('portal.upload_disk'))->url($facility->image_path) : null],
            ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'value' => $facility?->sort_order ?? 0],
            ['name' => 'is_active', 'label' => 'Aktif ditampilkan', 'type' => 'checkbox', 'value' => $facility?->is_active ?? true],
        ];
    }
}
