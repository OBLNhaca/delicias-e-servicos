<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'enterprise_id',
        'sale_date',
        'quantity_of_pieces',
        'iva',
        'discount',
        'client',
        'value_of_sale',
        'description'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function productsSale()
    {
        return $this->hasMany(ProductSale::class);
    }
    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class);
    }

    public function debts()
    {
        return $this->hasOne(Debt::class);
    }

}
