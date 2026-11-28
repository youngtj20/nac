<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'excerpt',
        'body',
        'featured_image',
        'template',
        'status',
        'show_in_nav',
        'show_in_footer',
        'nav_order',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'show_in_nav' => 'boolean',
        'show_in_footer' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeInNav(Builder $query): Builder
    {
        return $query->where('show_in_nav', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
