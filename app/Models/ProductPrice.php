<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductPrice extends Model
{
    protected $table = 'product_prices';
    protected $fillable = ['pro_id','emp_id','price','status','datetime'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'pro_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'emp_id');
    }

    public function sells(): HasMany
    {
        return $this->hasMany(Sell::class, 'pro_price_id');
    }
}
