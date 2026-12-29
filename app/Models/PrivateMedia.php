<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PrivateMedia extends Model
{
    protected $table = 'private_media';

    protected $fillable = [
        'uuid',
        'branch_id',
        'mediable_type',
        'mediable_id',
        'collection',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size_bytes',
        'exif_stripped',
        'requires_consent',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'exif_stripped' => 'boolean',
            'requires_consent' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * @return HasMany<SensitiveFileAccessLog, $this>
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(SensitiveFileAccessLog::class);
    }
}
