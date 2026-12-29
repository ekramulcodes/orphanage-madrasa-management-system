<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsGalleryAlbum extends Model
{
    use BelongsToBranch;
    use HasLocalizedAttributes;

    protected $fillable = [
        'branch_id',
        'slug',
        'title_bn',
        'title_en',
        'description_bn',
        'description_en',
        'cover_image_path',
        'child_safe_verified',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'child_safe_verified' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<CmsGalleryItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(CmsGalleryItem::class, 'album_id')->orderBy('sort_order');
    }
}
