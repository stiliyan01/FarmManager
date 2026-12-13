<?php

namespace App\Models;

use App\Enums\Role;
use App\Support\EmailHash;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'region_id',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email_hash',
    ];

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('email')) {
                $user->email_hash = EmailHash::make($user->email);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
            'email' => 'encrypted',
            'phone' => 'encrypted',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Търсене по имейл. Колоната email е криптирана, затова сравняваме хеша.
     */
    public function scopeWithEmail(Builder $query, string $email): void
    {
        $query->where('email_hash', EmailHash::make($email));
    }

    /**
     * Токените за смяна на парола се пазят по хеша, а не по самия имейл.
     */
    public function getEmailForPasswordReset(): string
    {
        return $this->email_hash;
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function ownedFarms(): HasMany
    {
        return $this->hasMany(Farm::class, 'owner_id');
    }

    public function vetAssignments(): HasMany
    {
        return $this->hasMany(FarmVet::class, 'vet_id');
    }

    public function assignedFarms(): BelongsToMany
    {
        return $this->belongsToMany(Farm::class, 'farm_vet', 'vet_id', 'farm_id')->wherePivotNull('valid_to');
    }

    public function vetEvents(): HasMany
    {
        return $this->hasMany(VetEvent::class, 'vet_id');
    }

    public function isActiveVetFor(Farm $farm): bool
    {
        return $this->vetAssignments()
            ->where('farm_id', $farm->id)
            ->whereNull('valid_to')
            ->exists();
    }
}
