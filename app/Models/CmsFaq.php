<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class CmsFaq extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'category',
        'question_bn',
        'question_en',
        'answer_bn',
        'answer_en',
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
