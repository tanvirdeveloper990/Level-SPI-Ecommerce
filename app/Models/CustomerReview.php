<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerReview extends Model
{
    protected $fillable = ['product_id', 'user_id', 'name', 'image', 'extra_images', 'star', 'description', 'status'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected function casts(): array
    {
        return ['extra_images' => 'array', 'star' => 'integer', 'status' => 'boolean'];
    }
}
