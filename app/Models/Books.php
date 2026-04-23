<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Books extends Model
{
    public function books(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    protected $fillable = [
        'name',
        'description',
        'created_at',
        'updated_at'
    ];
}
