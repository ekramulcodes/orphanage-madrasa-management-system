<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use App\Models\Concerns\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class CmsPost extends Model
{
    use BelongsToBranch;
    use HasLocalizedAttributes;
    use LogsActivity;

    public const string TYPE_NOTICE = 'notice';

    public const string TYPE_NEWS = 'news';

    public const string TYPE_EVENT = 'event';

    protected $fillable = [
        'branch_id',
        'type',
        'slug',
        'title_bn',
        'title_en',
        'excerpt_bn',
        'excerpt_en',
        'body_bn',
        'body_en',
        'body_ar',
        'featured_image_path',
        'attachment_path',
        'event_starts_at',
        'event_ends_at',
        'event_location_bn',
        'event_location_en',
        'is_pinned',
        'is_published',
        'published_at',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'event_starts_at' => 'datetime',
            'event_ends_at' => 'datetime',
            'published_at' => 'datetime',
            'is_pinned' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty()->dontLogEmptyChanges();
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(static function (Builder $q): void {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
