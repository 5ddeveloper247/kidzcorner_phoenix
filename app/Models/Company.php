<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name', 'email', 'address', 'phone', 'password', 'country', 'logo',
        'expires_at', 'allowed_sections',
    ];

    protected $casts = [
        'expires_at'       => 'datetime',
        'allowed_sections' => 'array',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'company_id');
    }

    public function licenses(): BelongsToMany
    {
        return $this->belongsToMany(License::class, 'company_license')->withTimestamps();
    }

    /** True once the expiry moment has passed. No expiry date means never expired. */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /** Seconds left until expiry, or null when no expiry is set. 0 once expired. */
    public function secondsRemaining(): ?int
    {
        if ($this->expires_at === null) {
            return null;
        }

        return max(0, now()->diffInSeconds($this->expires_at, false));
    }

    public function hasSection(string $key): bool
    {
        if ($this->relationLoaded('licenses')) {
            return $this->licenses->contains(fn (License $license) => $license->key === $key);
        }

        return $this->licenses()->where('licenses.key', $key)->exists();
    }

    public function syncLicenseKeys(array $keys): void
    {
        $ids = License::query()->whereIn('key', $keys)->pluck('id');
        $this->licenses()->sync($ids);
        $this->forceFill(['allowed_sections' => array_values($keys)])->save();
    }

    /** Sections this school was granted, as [key => label/url]. */
    public function grantedSections(): array
    {
        $this->loadMissing('licenses');

        return $this->licenses
            ->mapWithKeys(fn (License $license) => [
                $license->key => [
                    'label' => $license->label,
                    'url'   => $license->url,
                ],
            ])
            ->all();
    }
}
