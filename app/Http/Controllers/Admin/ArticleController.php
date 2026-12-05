<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::latest('published_at')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['image']);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['image'] = $this->storeImage($request);

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validatedData($request, $article);
        unset($data['image']);
        $data['slug'] = $this->uniqueSlug($data['title'], $article);
        $newImage = $this->storeImage($request);

        if ($newImage !== null) {
            $this->deleteStoredImage($article->getAttribute('image'));
            $data['image'] = $newImage;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteStoredImage($article->getAttribute('image'));
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Berita berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Article $article = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'published_at' => ['required', 'date'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:50000'],
            'image' => [$article ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'source' => ['nullable', 'url', 'max:2048'],
            'is_published' => ['required', 'boolean'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->storePublicly('uploads/articles', 'public');

        if ($path === false) {
            abort(500, 'Gambar berita gagal disimpan.');
        }

        return $path;
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path !== null && ! str_starts_with($path, 'company/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function uniqueSlug(string $title, ?Article $article = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $suffix = 2;

        while (Article::where('slug', $slug)->when($article, fn ($query) => $query->whereKeyNot($article->getKey()))->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
