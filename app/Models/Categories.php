<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categories extends Model
{
    public function category(): HasMany
    {
        return $this->hasMany(Books::class);
    }

    protected $fillable = [
        'category_id',
        'title',
        'author',
        'publish_year',
        'stock',
        'created_at',
        'updated_at'
    ];
}
