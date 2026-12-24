<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class License extends Model
{
    protected $fillable = [
        'key',
        'label',
        'url',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_license')->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function imageUrl(): ?string
    {
        if ($this->image) {
            return asset($this->image);
        }

        $defaults = [
            'isteam'     => 'assets/images/pptimages/isteam4.png',
            'micet'      => 'assets/images/pptimages/micet-gif.gif',
            'applet'     => 'assets/images/pptimages/micet.png',
            'phonics_l1' => 'assets/images/pptimages/phonic2.png',
            'phonics_l2' => 'assets/images/pptimages/phonic2.gif',
        ];

        return isset($defaults[$this->key]) ? asset($defaults[$this->key]) : null;
    }
}
