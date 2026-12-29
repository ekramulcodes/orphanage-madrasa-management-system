<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensitiveFileAccessLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'private_media_id',
        'user_id',
        'action',
        'ip_address',
        'user_agent',
        'viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<PrivateMedia, $this>
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(PrivateMedia::class, 'private_media_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
