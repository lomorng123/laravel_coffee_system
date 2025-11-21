<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ important
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'gender',
        'phone',
        'image',
        'status',
    ];
    
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'emp_id');
    }

    public function productPrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class, 'emp_id');
    }

    // Employee model
    public function user()  
    {
        return $this->belongsTo(User::class);
    }
}
