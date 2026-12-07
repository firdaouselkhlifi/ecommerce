<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- Dariori tkon had l-ligne
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory; // <--- W dariori tkon had l-kalima dakhil l-class

    protected $fillable = ['name', 'description','stock', 'price', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}