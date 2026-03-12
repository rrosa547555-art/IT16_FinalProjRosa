<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductInDetail extends Model
{
    protected $table = 'product_in_details';

    protected $fillable = [
        'product_in_id',
        'product_id',
        'quantity',
        'price',
    ];

    public $timestamps = false;

    public function productIn()
    {
        return $this->belongsTo(ProductIn::class, 'product_in_id');
    }

    public function product()
    {
        return $this->belongsTo(Inventory::class, 'product_id');
    }
}
