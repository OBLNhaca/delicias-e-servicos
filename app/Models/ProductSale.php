<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity_of_pieces',
        'total_value',
        // adicione outros campos conforme necessário
    ];

    /**
     * Relação com Sale
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Relação com Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}