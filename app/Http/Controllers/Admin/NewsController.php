<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use App\Models\NewsImage;
use App\Models\Tag;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('tags')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $news = $query->paginate(10)->withQueryString();
        return view('admin.news', compact('news'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('admin.news-form', compact('tags'));
    }

    public function store(StoreNewsRequest $request)
    {
        $validated = $request->validated();

        ImageOptimizer::transaction(function (ImageOptimizer $images) use ($request, $validated) {
            // Generate unique slug with collision check and non-empty fallback
            $baseSlug = Str::slug($validated['title']);
            if ($baseSlug === '') {
                $baseSlug = 'berita-' . Str::lower(Str::random(6));
            }
            $slug = $baseSlug;
            $counter = 1;
            while (News::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $news = News::create([
                'title' => $validated['title'],
                'slug' => $slug,
                'author' => $validated['author'],
                'quote' => $validated['quote'] ?? null,
                'content' => $validated['content'],
            ]);

            // Handle images
            for ($i = 1; $i <= 3; $i++) {
                if ($request->hasFile("image_{$i}")) {
                    $path = $images->upload($request->file("image_{$i}"), 'news', 1920, 1440);
                    NewsImage::create([
                        'news_id' => $news->id,
                        'image' => $path,
                        'position' => $i,
                    ]);
                }
            }
            $this->compactImagePositions($news);

            // Handle tags
            if ($request->filled('tags')) {
                $tagNames = array_map('trim', explode(',', $request->tags));
                $tagIds = [];
                foreach ($tagNames as $name) {
                    if ($name === '') continue;
                    $tagSlug = Str::slug($name);
                    if ($tagSlug === '') continue;
                    $tag = Tag::firstOrCreate(
                        ['slug' => $tagSlug],
                        ['name' => $name]
                    );
                    $tagIds[] = $tag->id;
                }
                $news->tags()->sync(array_values(array_unique($tagIds)));
            }

            // Handle subsections
            if ($request->has('subsections')) {
                foreach ($request->subsections as $index => $sub) {
                    if (!empty($sub['title']) && !empty($sub['content'])) {
                        $news->subsections()->create([
                            'title' => $sub['title'],
                            'content' => $sub['content'],
                            'sort_order' => $index + 1,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        $news->load('images', 'tags', 'subsections');
        $tags = Tag::all();
        return view('admin.news-form', compact('news', 'tags'));
    }

    public function update(UpdateNewsRequest $request, News $news)
    {
        $validated = $request->validated();

        ImageOptimizer::transaction(function (ImageOptimizer $images) use ($request, $validated, $news) {
            $news = News::query()->lockForUpdate()->findOrFail($news->id);
            $deleteIds = $validated['delete_image_ids'] ?? [];
            $hasUpload = ($validated['image_1'] ?? $validated['image_2'] ?? $validated['image_3'] ?? null) !== null;
            if (!$hasUpload && !$news->images()->whereNotIn('id', $deleteIds)->exists()) {
                throw ValidationException::withMessages(['image_1' => 'Berita harus memiliki minimal satu gambar.']);
            }

            $news->update([
                'title' => $validated['title'],
                'author' => $validated['author'],
                'quote' => $validated['quote'] ?? null,
                'content' => $validated['content'],
            ]);

            // Delete images marked for removal
            if ($deleteIds !== []) {
                $imagesToDelete = $news->images()
                    ->whereIn('id', $deleteIds)
                    ->get();
                foreach ($imagesToDelete as $imgToDelete) {
                    $images->retire($imgToDelete, 'image');
                    $imgToDelete->delete();
                }
            }

            // Re-number remaining images before applying slot replacements/additions
            $this->compactImagePositions($news);

            // Handle images
            for ($i = 1; $i <= 3; $i++) {
                if ($request->hasFile("image_{$i}")) {
                    $path = $images->upload($request->file("image_{$i}"), 'news', 1920, 1440);
                    $existing = $news->images()->where('position', $i)->first();
                    if ($existing) {
                        $images->retire($existing, 'image');
                        $existing->delete();
                    }
                    NewsImage::create([
                        'news_id' => $news->id,
                        'image' => $path,
                        'position' => $i,
                    ]);
                }
            }

            // Ensure final image positions have no gaps (1..N)
            $this->compactImagePositions($news);

            // Handle tags
            if ($request->filled('tags')) {
                $tagNames = array_map('trim', explode(',', $request->tags));
                $tagIds = [];
                foreach ($tagNames as $name) {
                    if ($name === '') continue;
                    $tagSlug = Str::slug($name);
                    if ($tagSlug === '') continue;
                    $tag = Tag::firstOrCreate(
                        ['slug' => $tagSlug],
                        ['name' => $name]
                    );
                    $tagIds[] = $tag->id;
                }
                $news->tags()->sync(array_values(array_unique($tagIds)));
            } else {
                $news->tags()->detach();
            }

            // Handle subsections
            $news->subsections()->delete();
            if ($request->has('subsections')) {
                foreach ($request->subsections as $index => $sub) {
                    if (!empty($sub['title']) && !empty($sub['content'])) {
                        $news->subsections()->create([
                            'title' => $sub['title'],
                            'content' => $sub['content'],
                            'sort_order' => $index + 1,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        // Keep image files on disk on soft-delete so restored records retain media
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function compactImagePositions(News $news): void
    {
        $remaining = $news->images()->orderBy('position')->orderBy('id')->get();
        foreach ($remaining as $index => $image) {
            $targetPosition = $index + 1;
            if ((int) $image->position !== $targetPosition) {
                $image->update(['position' => $targetPosition]);
            }
        }
    }
}
