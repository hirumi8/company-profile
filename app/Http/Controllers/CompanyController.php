<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function equipment(Request $request)
    {
        $input = $request->validate([
            'q' => 'nullable|string|max:80',
            'kategori' => 'nullable|string|max:80',
        ]);
        $query = trim($input['q'] ?? '');
        $category = $input['kategori'] ?? '';
        $storedEquipment = [];

        foreach (Equipment::orderBy('id')->get() as $equipment) {
            $storedEquipment[] = [
                'id' => (string) $equipment->getKey(),
                'name' => $equipment->getAttribute('name'),
                'category' => $equipment->getAttribute('category'),
                'brand' => $equipment->getAttribute('brand'),
                'type' => $equipment->getAttribute('type'),
                'power' => $equipment->getAttribute('power'),
                'payload' => $equipment->getAttribute('payload'),
                'units' => $equipment->getAttribute('units'),
                'image' => $equipment->getAttribute('image'),
                'image_url' => $equipment->getAttribute('image_url'),
                'source' => $equipment->getAttribute('source'),
            ];
        }

        $items = (empty($storedEquipment) ? collect(config('arkato.equipment'))->map(function ($item) {
            $item['image_url'] = asset('image/'.$item['image']);

            return $item;
        }) : collect($storedEquipment));
        $categories = collect(config('arkato.categories'))
            ->merge($items->pluck('category'))
            ->unique()
            ->values();
        $items = $items->filter(function ($item) use ($query, $category) {
            return ($category === '' || $item['category'] === $category)
                && ($query === '' || str_contains(mb_strtolower($item['name'].' '.$item['brand'].' '.$item['type']), mb_strtolower($query)));
        })->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $equipment = new LengthAwarePaginator($items->forPage($page, 12), $items->count(), 12, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('company.equipment', compact('equipment', 'query', 'category', 'categories'));
    }

    public function profile(): View
    {
        return view('company.profile', [
            'profile' => CompanyProfile::first(),
        ]);
    }

    public function contact(): View
    {
        return view('company.contact', [
            'profile' => CompanyProfile::first(),
        ]);
    }

    public function journal(): View
    {
        $articles = collect();

        foreach (Article::where('is_published', true)
            ->latest('published_at')
            ->get() as $article) {
            $articles->push([
                'title' => $article->getAttribute('title'),
                'date' => $article->getAttribute('published_at')->toDateString(),
                'category' => $article->getAttribute('category'),
                'excerpt' => $article->getAttribute('excerpt'),
                'image_url' => $article->getAttribute('image_url'),
                'source' => $article->getAttribute('source'),
                'url' => $article->getAttribute('source') ?: route('company.article', $article->getAttribute('slug')),
            ]);
        }

        if ($articles->isEmpty()) {
            $articles = collect(config('arkato.articles'))->map(function ($article) {
                $article['image_url'] = asset('image/'.$article['image']);
                $article['url'] = $article['source'];

                return $article;
            });
        }

        return view('company.journal', compact('articles'));
    }

    public function article(Article $article): View
    {
        abort_unless($article->is_published, 404);

        return view('company.article', compact('article'));
    }
}
