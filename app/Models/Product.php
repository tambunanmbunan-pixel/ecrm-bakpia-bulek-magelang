<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'variant',
        'description',
        'composition',
        'pieces_per_box',
        'shelf_life',
        'price',
        'stock_daily',
        'image',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'pieces_per_box' => 'integer',
            'price' => 'integer',
            'stock_daily' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
