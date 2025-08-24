<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'actual_price',
        'qty',
        'sub_total',
        'taxes',
        'status',
        'billing_data',
        'customer_data'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
