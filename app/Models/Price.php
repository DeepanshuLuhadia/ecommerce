<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = ['product_id', 'type', 'currency', 'amount', 'moq', 'is_active'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
