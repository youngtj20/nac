<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AddressCode extends Model
{
    protected $fillable = ['code', 'state', 'lga', 'ward', 'area', 'street'];

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = trim($term);

        return $query->where(function (Builder $q) use ($term) {
            $q->where('code', 'like', "%{$term}%")
                ->orWhere('area', 'like', "%{$term}%")
                ->orWhere('street', 'like', "%{$term}%")
                ->orWhere('lga', 'like', "%{$term}%")
                ->orWhere('state', 'like', "%{$term}%");
        });
    }
}
