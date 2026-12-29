<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class CmsPage extends Model
{
    use BelongsToBranch;
    use HasLocalizedAttributes;
    use LogsActivity;

    protected $fillable = [
        'branch_id',
        'slug',
        'title_bn',
        'title_en',
        'body_bn',
        'body_en',
        'body_ar',
        'meta_title_bn',
        'meta_title_en',
        'meta_description_bn',
        'meta_description_en',
        'og_image_path',
        'is_published',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_system' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty()->dontLogEmptyChanges();
    }
}
