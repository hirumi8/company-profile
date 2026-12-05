<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $category
 * @property string $brand
 * @property string $type
 * @property string $power
 * @property string $payload
 * @property string $units
 * @property string $image
 * @property string|null $source
 * @property string $image_url
 */
class Equipment extends Model
{
    protected $fillable = [
        'name',
        'category',
        'brand',
        'type',
        'power',
        'payload',
        'units',
        'image',
        'source',
    ];

    public function getImageUrlAttribute(): string
    {
        $image = $this->getAttribute('image');

        return str_starts_with($image, 'company/')
            ? asset('image/'.$image)
            : asset('storage/'.$image);
    }
}
