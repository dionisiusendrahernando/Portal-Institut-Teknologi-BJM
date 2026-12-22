<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends ResourceController
{
    public function index(Request $request): View
    {
        $records = Post::query()
            ->when($request->filled('q'), fn ($query) => $query->whereLike('title', '%'.$request->string('q').'%'))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return $this->indexView('Berita & Pengumuman', 'admin.posts', Post::class, $records, [
            'title' => 'Judul',
            'post_type' => 'Jenis',
            'status' => 'Status',
            'published_at' => 'Tanggal terbit',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return $this->createView('Berita / Pengumuman', 'admin.posts', Post::class, $this->fields());
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = UniqueSlug::make(Post::class, $data['title']);
        $data['image_path'] = $this->storeUpload($request->file('image'), 'posts');
        $data['published_at'] = $this->publishedAt($data['status'], $data['published_at'] ?? null);
        $data['category'] = $data['category'] ?? null;
        $data['excerpt'] = $data['excerpt'] ?? null;

        Post::query()->create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil dibuat.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return $this->editView('Berita / Pengumuman', 'admin.posts', Post::class, $post, $this->fields($post));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['slug'] = UniqueSlug::make(Post::class, $data['title'], $post->id);
        $data['image_path'] = $this->storeUpload($request->file('image'), 'posts', $post->image_path);
        $data['published_at'] = $this->publishedAt($data['status'], $data['published_at'] ?? null);
        $data['category'] = $data['category'] ?? null;
        $data['excerpt'] = $data['excerpt'] ?? null;

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        $this->deleteUpload($post->image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil dihapus.');
    }

    /** @return list<array<string, mixed>> */
    private function fields(?Post $post = null): array
    {
        return [
            ['name' => 'post_type', 'label' => 'Jenis konten', 'type' => 'select', 'required' => true, 'value' => $post?->post_type, 'options' => ['news' => 'Berita', 'announcement' => 'Pengumuman']],
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'value' => $post?->title],
            ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'value' => $post?->category],
            ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'value' => $post?->excerpt],
            ['name' => 'body', 'label' => 'Isi konten', 'type' => 'textarea', 'required' => true, 'value' => $post?->body, 'rows' => 10],
            ['name' => 'image', 'label' => 'Gambar (maks. 2 MB)', 'type' => 'file', 'accept' => 'image/*', 'current_url' => $post?->image_path ? Storage::disk(config('portal.upload_disk'))->url($post->image_path) : null],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'value' => $post?->status ?? 'draft', 'options' => ['draft' => 'Draf', 'published' => 'Terbit']],
            ['name' => 'published_at', 'label' => 'Tanggal terbit', 'type' => 'datetime-local', 'value' => $post?->published_at?->format('Y-m-d\TH:i')],
        ];
    }

    private function publishedAt(string $status, ?string $publishedAt): ?string
    {
        if ($status !== 'published') {
            return null;
        }

        return $publishedAt ?? now()->toDateTimeString();
    }
}
