<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Frame extends Model
{
    protected $fillable = [
        'name',
        'image_path'
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}