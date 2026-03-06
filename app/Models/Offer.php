<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'coupon_code', 'discount_percentage',
        'image', 'valid_until', 'active'
    ];

    protected $casts = [
        'active' => 'boolean',
        'valid_until' => 'date',
        'discount_percentage' => 'integer',
    ];
}