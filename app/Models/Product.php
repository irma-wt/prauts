<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    // Many-to-many: product has many categories
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    // Belongs to user (one-to-many inverse)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
