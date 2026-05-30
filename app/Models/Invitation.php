<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'invited_by_user_id',
        'email',
        'role',
        'token',
        'accepted_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'role' => Role::class,
            'accepted_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by_user_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereNull('accepted_at')->where('expires_at', '>', now());
    }

    /**
     * Limit invitations to those the given user is allowed to see.
     * SuperAdmin → all, Admin → their company, anyone else → none.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isAdmin() && $user->company_id) {
            return $query->where('company_id', $user->company_id);
        }

        return $query->whereKey(0);
    }

    public function isPending(): bool
    {
        return $this->accepted_at === null && $this->expires_at?->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->expires_at?->isPast() ?? false;
    }

    public function isAccepted(): bool
    {
        return $this->accepted_at !== null;
    }

    public static function generateToken(): string
    {
        do {
            $token = Str::random(64);
        } while (static::query()->where('token', $token)->exists());

        return $token;
    }

    /**
     * Create a fresh pending invitation. Caller is responsible for sending the email.
     */
    public static function createPending(
        Company $company,
        User $inviter,
        string $email,
        Role $role,
        int $expiresInDays = 7,
    ): self {
        return static::create([
            'company_id' => $company->id,
            'invited_by_user_id' => $inviter->id,
            'email' => $email,
            'role' => $role,
            'token' => static::generateToken(),
            'expires_at' => now()->addDays($expiresInDays),
        ]);
    }
}
