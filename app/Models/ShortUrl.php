<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ShortUrl extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'code',
        'original_url',
        'clicks',
    ];

    protected function casts(): array
    {
        return [
            'clicks' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Full short URL (publicly resolvable).
     */
    protected function shortUrl(): Attribute
    {
        return Attribute::get(fn () => url('/s/'.$this->code));
    }

    public function recordClick(): void
    {
        $this->increment('clicks');
    }

    public static function generateUniqueCode(int $length = 7): string
    {
        do {
            $code = Str::random($length);
        } while (static::query()->where('code', $code)->exists());

        return $code;
    }

    /**
     * Limit short URLs to those the given user is allowed to see.
     * SuperAdmin → all, Admin → company-scoped, Member → only their own.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isAdmin()) {
            return $query->where('company_id', $user->company_id);
        }

        if ($user->isMember()) {
            return $query->where('user_id', $user->id);
        }

        return $query->whereKey(0);
    }
}
