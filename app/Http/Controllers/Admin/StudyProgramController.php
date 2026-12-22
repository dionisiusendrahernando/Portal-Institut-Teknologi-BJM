<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends ResourceController
{
    public function index(Request $request): View
    {
        $records = StudyProgram::query()
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return $this->indexView('Program Studi', 'admin.study-programs', StudyProgram::class, $records, [
            'name' => 'Nama',
            'degree' => 'Jenjang',
            'accreditation' => 'Akreditasi',
            'is_active' => 'Status',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return $this->createView('Program Studi', 'admin.study-programs', StudyProgram::class, $this->fields());
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::make(StudyProgram::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');
        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dibuat.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return $this->editView('Program Studi', 'admin.study-programs', StudyProgram::class, $studyProgram, $this->fields($studyProgram));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::make(StudyProgram::class, $data['name'], $studyProgram->id);
        $data['is_active'] = $request->boolean('is_active');
        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?StudyProgram $program = null): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama program studi', 'type' => 'text', 'required' => true, 'value' => $program?->name],
            ['name' => 'degree', 'label' => 'Jenjang', 'type' => 'text', 'required' => true, 'value' => $program?->degree ?? 'Sarjana (S1)'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $program?->description],
            ['name' => 'accreditation', 'label' => 'Akreditasi', 'type' => 'text', 'value' => $program?->accreditation],
            ['name' => 'is_active', 'label' => 'Aktif ditampilkan', 'type' => 'checkbox', 'value' => $program?->is_active ?? true],
        ];
    }
}
