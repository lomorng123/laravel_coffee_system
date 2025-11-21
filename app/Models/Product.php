<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['cat_id','pro_name','picture','stock','status'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'cat_id');
    }

    public function productPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class, 'pro_id');
    }

    // Convenience: latest active price (if you want)
    public function latestPrice()
    {
        return $this->hasOne(ProductPrice::class, 'pro_id')->latestOfMany('datetime');
    }
}
