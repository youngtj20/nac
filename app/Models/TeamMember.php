<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'organisation',
        'member_group',
        'bio',
        'photo',
        'email',
        'linkedin',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeLeadership(Builder $query): Builder
    {
        return $query->where('member_group', 'leadership');
    }

    public function scopeCouncilMembers(Builder $query): Builder
    {
        return $query->where('member_group', 'council');
    }
}
