<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ResearcherRequest;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResearcherController extends ResourceController
{
    public function index(Request $request): View
    {
        $records = Researcher::query()
            ->with('studyProgram')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return $this->indexView('Dosen / Peneliti', 'admin.researchers', Researcher::class, $records, [
            'name' => 'Nama',
            'email' => 'Email',
            'studyProgram.name' => 'Program studi',
            'position' => 'Jabatan',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Researcher::class);

        return $this->createView('Dosen / Peneliti', 'admin.researchers', Researcher::class, $this->fields());
    }

    public function store(ResearcherRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photo']);
        $data['slug'] = UniqueSlug::make(Researcher::class, $data['name']);
        $data['photo_path'] = $this->storeUpload($request->file('photo'), 'researchers');
        $data['expertise'] = $data['expertise'] ?? [];
        $data['education'] = $data['education'] ?? [];
        $data['is_active'] = $request->boolean('is_active');
        Researcher::query()->create($data);

        return redirect()->route('admin.researchers.index')->with('status', 'Profil dosen berhasil dibuat.');
    }

    public function edit(Researcher $researcher): View
    {
        $this->authorize('update', $researcher);

        return $this->editView('Dosen / Peneliti', 'admin.researchers', Researcher::class, $researcher, $this->fields($researcher));
    }

    public function update(ResearcherRequest $request, Researcher $researcher): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photo']);
        $data['slug'] = UniqueSlug::make(Researcher::class, $data['name'], $researcher->id);
        $data['photo_path'] = $this->storeUpload($request->file('photo'), 'researchers', $researcher->photo_path);
        $data['expertise'] = $data['expertise'] ?? [];
        $data['education'] = $data['education'] ?? [];
        $data['is_active'] = $request->boolean('is_active');
        $researcher->update($data);

        return redirect()->route('admin.researchers.index')->with('status', 'Profil dosen berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        $this->authorize('delete', $researcher);
        $this->deleteUpload($researcher->photo_path);
        $researcher->delete();

        return redirect()->route('admin.researchers.index')->with('status', 'Profil dosen berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?Researcher $researcher = null): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'required' => true, 'value' => $researcher?->name],
            ['name' => 'academic_title', 'label' => 'Gelar akademik', 'type' => 'text', 'value' => $researcher?->academic_title],
            ['name' => 'position', 'label' => 'Jabatan akademik', 'type' => 'text', 'value' => $researcher?->position],
            ['name' => 'study_program_id', 'label' => 'Program studi', 'type' => 'select', 'value' => $researcher?->study_program_id, 'options' => ['' => 'Belum ditentukan'] + StudyProgram::query()->orderBy('name')->pluck('name', 'id')->all()],
            ['name' => 'nidn', 'label' => 'NIDN', 'type' => 'text', 'value' => $researcher?->nidn],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $researcher?->email],
            ['name' => 'bio', 'label' => 'Biografi', 'type' => 'textarea', 'value' => $researcher?->bio],
            ['name' => 'expertise', 'label' => 'Bidang kepakaran (pisahkan dengan koma)', 'type' => 'text', 'value' => $researcher?->expertise ? implode(', ', $researcher->expertise) : null],
            ['name' => 'education', 'label' => 'Riwayat pendidikan (pisahkan dengan koma)', 'type' => 'textarea', 'value' => $researcher?->education ? implode(', ', $researcher->education) : null],
            ['name' => 'photo', 'label' => 'Foto (maks. 2 MB)', 'type' => 'file', 'accept' => 'image/*', 'current_url' => $researcher?->photo_path ? Storage::disk(config('portal.upload_disk'))->url($researcher->photo_path) : null],
            ['name' => 'is_active', 'label' => 'Aktif ditampilkan', 'type' => 'checkbox', 'value' => $researcher?->is_active ?? true],
        ];
    }
}
