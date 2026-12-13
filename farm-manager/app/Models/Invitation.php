<?php

namespace App\Models;

use App\Enums\Role;
use App\Support\EmailHash;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'email',
        'role',
        'token',
        'accepted_at',
        'expires_at',
    ];

    protected $hidden = [
        'email_hash',
    ];

    protected static function booted(): void
    {
        static::saving(function (Invitation $invitation) {
            if ($invitation->isDirty('email')) {
                $invitation->email_hash = EmailHash::make($invitation->email);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'email' => 'encrypted',
            'role' => Role::class,
            'accepted_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function status(): string
    {
        if ($this->accepted_at !== null) {
            return 'accepted';
        }

        if ($this->expires_at->isPast()) {
            return 'expired';
        }

        return 'pending';
    }

    public function statusLabel(): string
    {
        return match ($this->status()) {
            'accepted' => 'приета',
            'expired' => 'изтекла',
            'pending' => 'чака отговор',
        };
    }
}
