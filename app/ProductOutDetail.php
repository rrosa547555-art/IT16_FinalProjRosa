<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductOutDetail extends Model
{
    protected $table = 'product_out_details';

    public $timestamps = false;

    protected $fillable = [
        'product_out_id',
        'product_id',
        'quantity',
        'price',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function productOut()
    {
        return $this->belongsTo(ProductOut::class, 'product_out_id');
    }

    public function product()
    {
        return $this->belongsTo(Inventory::class, 'product_id');

    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'product_id');
    }

}
