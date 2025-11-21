<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sell extends Model
{
    protected $fillable = ['invoice_id','pro_price_id','qty','status'];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function productPrice(): BelongsTo
    {
        return $this->belongsTo(ProductPrice::class, 'pro_price_id');
    }

    // shortcut to the underlying product via productPrice
    public function product()
    {
        return $this->hasOneThrough(Product::class, ProductPrice::class,
            'id',        // Foreign key on ProductPrice (local key in this relation) -> pro_price_id references id
            'id',        // Foreign key on Product (local key in ProductPrice relation) -> products.id
            'pro_price_id', // Local key on Sell (this table) to join ProductPrice.id
            'pro_id'     // Local key on ProductPrice to join Product.id
        );
    }
}
