<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PublicationRequest;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicationController extends ResourceController
{
    public function index(Request $request): View
    {
        $records = Publication::query()
            ->with(['studyProgram', 'researchers'])
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return $this->indexView('Publikasi', 'admin.publications', Publication::class, $records, [
            'title' => 'Judul',
            'type' => 'Jenis',
            'year' => 'Tahun',
            'studyProgram.name' => 'Program studi',
            'status' => 'Status',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Publication::class);

        return $this->createView('Publikasi', 'admin.publications', Publication::class, $this->fields());
    }

    public function store(PublicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $researcherIds = $data['researchers'];
        unset($data['researchers'], $data['file']);
        $data['slug'] = UniqueSlug::make(Publication::class, $data['title']);
        $data['file_path'] = $this->storeUpload($request->file('file'), 'publications');
        $data['keywords'] = $data['keywords'] ?? [];
        $data['citation_count'] = $data['citation_count'] ?? 0;

        $publication = Publication::query()->create($data);
        $publication->researchers()->sync($this->authorOrder($researcherIds));

        return redirect()->route('admin.publications.index')->with('status', 'Publikasi berhasil dibuat.');
    }

    public function edit(Publication $publication): View
    {
        $this->authorize('update', $publication);

        return $this->editView('Publikasi', 'admin.publications', Publication::class, $publication->load('researchers'), $this->fields($publication));
    }

    public function update(PublicationRequest $request, Publication $publication): RedirectResponse
    {
        $data = $request->validated();
        $researcherIds = $data['researchers'];
        unset($data['researchers'], $data['file']);
        $data['slug'] = UniqueSlug::make(Publication::class, $data['title'], $publication->id);
        $data['file_path'] = $this->storeUpload($request->file('file'), 'publications', $publication->file_path);
        $data['keywords'] = $data['keywords'] ?? [];
        $data['citation_count'] = $data['citation_count'] ?? 0;

        $publication->update($data);
        $publication->researchers()->sync($this->authorOrder($researcherIds));

        return redirect()->route('admin.publications.index')->with('status', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $this->authorize('delete', $publication);
        $this->deleteUpload($publication->file_path);
        $publication->delete();

        return redirect()->route('admin.publications.index')->with('status', 'Publikasi berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?Publication $publication = null): array
    {
        $researcherIds = $publication?->researchers->pluck('id')->all() ?? [''];

        return [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'value' => $publication?->title],
            ['name' => 'abstract', 'label' => 'Abstrak', 'type' => 'textarea', 'required' => true, 'value' => $publication?->abstract, 'rows' => 8],
            ['name' => 'type', 'label' => 'Jenis publikasi', 'type' => 'select', 'required' => true, 'value' => $publication?->type, 'options' => ['Jurnal Internasional' => 'Jurnal Internasional', 'Jurnal Nasional' => 'Jurnal Nasional', 'Prosiding' => 'Prosiding', 'Buku' => 'Buku']],
            ['name' => 'year', 'label' => 'Tahun', 'type' => 'number', 'required' => true, 'value' => $publication?->year ?? now()->year],
            ['name' => 'study_program_id', 'label' => 'Program studi', 'type' => 'select', 'required' => true, 'value' => $publication?->study_program_id, 'options' => StudyProgram::query()->orderBy('name')->pluck('name', 'id')->all()],
            ['name' => 'researchers', 'label' => 'Penulis (urutkan dari penulis pertama)', 'type' => 'ordered-select', 'required' => true, 'value' => $researcherIds, 'options' => Researcher::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all()],
            ['name' => 'doi', 'label' => 'DOI (opsional)', 'type' => 'text', 'value' => $publication?->doi],
            ['name' => 'publisher', 'label' => 'Penerbit', 'type' => 'text', 'value' => $publication?->publisher],
            ['name' => 'published_at', 'label' => 'Tanggal terbit', 'type' => 'date', 'value' => $publication?->published_at?->format('Y-m-d')],
            ['name' => 'file', 'label' => 'Naskah PDF (maks. 2 MB)', 'type' => 'file', 'accept' => 'application/pdf', 'current_url' => $publication?->file_path ? Storage::disk(config('portal.upload_disk'))->url($publication->file_path) : null],
            ['name' => 'keywords', 'label' => 'Kata kunci (pisahkan dengan koma)', 'type' => 'textarea', 'value' => $publication?->keywords ? implode(', ', $publication->keywords) : null],
            ['name' => 'citation_count', 'label' => 'Jumlah sitasi', 'type' => 'number', 'value' => $publication?->citation_count ?? 0],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'value' => $publication?->status ?? 'draft', 'options' => ['draft' => 'Draf', 'published' => 'Terbit']],
        ];
    }

    /** @param  list<int|string>  $researcherIds
     * @return array<int, array{author_order: int}>
     */
    private function authorOrder(array $researcherIds): array
    {
        $authors = [];

        foreach (array_values($researcherIds) as $index => $researcherId) {
            $authors[(int) $researcherId] = ['author_order' => $index + 1];
        }

        return $authors;
    }
}
