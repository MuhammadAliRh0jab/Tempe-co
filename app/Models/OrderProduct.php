<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    use HasFactory;
    
    protected $table = 'order_products'; // Explicitly set if needed, although it should be plural by default.
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
