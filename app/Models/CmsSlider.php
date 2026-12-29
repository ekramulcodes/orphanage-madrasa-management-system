<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class CmsSlider extends Model
{
    use BelongsToBranch;
    use HasLocalizedAttributes;

    protected $fillable = [
        'branch_id',
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'arabic_ayah',
        'image_path',
        'cta_label_bn',
        'cta_label_en',
        'cta_url',
        'secondary_cta_label_bn',
        'secondary_cta_label_en',
        'secondary_cta_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
