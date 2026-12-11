<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void{
        static::saving(fn (Service $s) => $s->slug ??= Str::slug($s->name));
    }

    public function scopeActive(Builder $q): Builder{
        return $q->where('is_active', true)->orderBy('position');
    }

    public function fields(): HasMany{
        return $this->hasMany(ServiceField::class)->orderBy('position');
    }

    public function stepTemplates(): HasMany{
        return $this->hasMany(StepTemplate::class)->orderBy('position');
    }

    public function quoteRequests(): HasMany{
        return $this->hasMany(QuoteRequest::class);
    }

    public function quotes(): HasMany{
        return $this->hasMany(Quote::class);
    }

    public function projects(): HasMany{
        return $this->hasMany(Project::class);
    }

    public function getImageUrlAttribute(): ?string{
        return $this->image ? asset('assets/images/'.$this->image) : null;
    }
}