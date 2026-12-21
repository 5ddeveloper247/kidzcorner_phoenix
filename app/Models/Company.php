<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        return in_array($key, $this->allowed_sections ?? [], true);
    }

    /** Sections this school was granted, as [key => config entry]. */
    public function grantedSections(): array
    {
        return array_intersect_key(config('sections', []), array_flip($this->allowed_sections ?? []));
    }
}
