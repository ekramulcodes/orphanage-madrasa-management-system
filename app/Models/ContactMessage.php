<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use BelongsToBranch;

    protected $fillable = [
        'branch_id',
        'name',
        'phone',
        'email',
        'subject',
        'message',
        'ip_address',
        'status',
        'admin_notes',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }
}
