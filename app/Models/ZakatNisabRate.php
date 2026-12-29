<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ZakatNisabRate extends Model
{
    use LogsActivity;

    protected $fillable = [
        'gold_price_per_gram_paisa',
        'silver_price_per_gram_paisa',
        'gold_nisab_grams',
        'silver_nisab_grams',
        'default_basis',
        'source_note_bn',
        'source_note_en',
        'effective_at',
        'updated_by',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gold_price_per_gram_paisa' => 'integer',
            'silver_price_per_gram_paisa' => 'integer',
            'gold_nisab_grams' => 'decimal:3',
            'silver_nisab_grams' => 'decimal:3',
            'effective_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
