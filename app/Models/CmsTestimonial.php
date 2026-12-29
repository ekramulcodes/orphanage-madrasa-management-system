<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class CmsTestimonial extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'author_name_bn',
        'author_name_en',
        'author_role_bn',
        'author_role_en',
        'quote_bn',
        'quote_en',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
