<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsGalleryItem extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'album_id',
        'media_type',
        'path_or_url',
        'caption_bn',
        'caption_en',
        'contains_children_faces',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'contains_children_faces' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<CmsGalleryAlbum, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(CmsGalleryAlbum::class, 'album_id');
    }
}
