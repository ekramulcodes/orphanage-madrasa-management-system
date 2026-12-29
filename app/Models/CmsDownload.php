<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;

class CmsDownload extends Model
{
    use BelongsToBranch;
    use HasLocalizedAttributes;

    protected $fillable = [
        'branch_id',
        'category',
        'title_bn',
        'title_en',
        'description_bn',
        'description_en',
        'file_path',
        'file_size_bytes',
        'download_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'file_size_bytes' => 'integer',
            'download_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
