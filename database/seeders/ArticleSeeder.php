<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('arkato.articles') as $item) {
            $slug = Str::slug($item['title']);
            $article = Article::firstOrNew(['source' => $item['source']]);
            $article->fill([
                'title' => $item['title'],
                'slug' => $slug,
                'category' => $item['category'],
                'published_at' => $item['date'],
                'excerpt' => $item['excerpt'],
                'content' => $item['excerpt'],
                'image' => $item['image'],
                'is_published' => true,
            ]);
            $article->save();
        }
    }
}
