<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'capital',
        'zone',
        'lgas_total',
        'lgas_participating',
        'committee_status',
        'implementation_status',
        'summary',
        'focal_officer',
        'focal_email',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'lgas_total' => 'integer',
        'lgas_participating' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->implementation_status) {
            'Advanced' => '#004E34',
            'Implementation' => '#007D53',
            'Assessment' => '#8FD4B7',
            default => '#CCE9DD',
        };
    }

    public function getCoveragePercentAttribute(): ?int
    {
        if (! $this->lgas_total || $this->lgas_participating === null) {
            return null;
        }

        return (int) round(($this->lgas_participating / $this->lgas_total) * 100);
    }
}
