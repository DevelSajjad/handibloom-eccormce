<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Maker extends Model
{
    protected $fillable = ['slug', 'name', 'initials', 'city', 'since', 'note'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
