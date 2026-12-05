<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $company_name
 * @property string $tagline
 * @property string $description
 * @property string $history
 * @property \Illuminate\Support\Carbon $founded_at
 * @property string $address
 * @property string $email
 * @property string $phone
 */
class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'description',
        'history',
        'founded_at',
        'address',
        'email',
        'phone',
    ];

    protected function casts(): array
    {
        return [
            'founded_at' => 'date',
        ];
    }
}
