<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductStock extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'product_stock';

    protected $fillable = [
        'product_id',
        'stock_id',
        'quantity',
        'purchase_unitary_price',
        'sale_unitary_price',
        'remaining_quantity',
        'ajust_rasion',
        'unity_of_measuring',
        'maximium_discount',
        'expire_date'
    ];

}
