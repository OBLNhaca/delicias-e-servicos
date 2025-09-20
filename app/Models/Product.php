<?php

namespace App\Models;

use FontLib\Table\Type\fpgm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'type',
        'reference',
        'barcode',
        'price'
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'product_sales', 'product_id', 'sale_id');
    }

    public function stocks(): BelongsToMany
    {
        return $this->belongsToMany(Stock::class, 'product_stock', 'stock_id', 'product_id');
    }

    public function brokenProducts() {
        return $this->hasMany(brokenProduct::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
