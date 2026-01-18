<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'name_ar',
        'icon',
        'color',
    ];

    /**
     * Get the requests for this category.
     */
    public function requests(): HasMany
    {
        return $this->hasMany(CitizenRequest::class);
    }
}
