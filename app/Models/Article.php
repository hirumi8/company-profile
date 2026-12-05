<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $category
 * @property \Illuminate\Support\Carbon $published_at
 * @property string $excerpt
 * @property string $content
 * @property string|null $image
 * @property string|null $source
 * @property bool $is_published
 * @property string|null $image_url
 */
class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'published_at',
        'excerpt',
        'content',
        'image',
        'source',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image === null) {
            return null;
        }

        $image = $this->getAttribute('image');

        return str_starts_with($image, 'company/')
            ? asset('image/'.$image)
            : asset('storage/'.$image);
    }
}
