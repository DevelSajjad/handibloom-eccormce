<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'product_id', 'name', 'initials', 'stars', 'date_label',
        'verified', 'photos', 'title', 'body', 'helpful',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'photos' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
