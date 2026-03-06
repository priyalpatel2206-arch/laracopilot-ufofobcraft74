<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'canteen_id', 'name', 'description', 'price', 'image',
        'cuisine', 'category', 'rating', 'available', 'featured', 'is_veg'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:1',
        'available' => 'boolean',
        'featured' => 'boolean',
        'is_veg' => 'boolean',
    ];

    public function canteen()
    {
        return $this->belongsTo(Canteen::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}