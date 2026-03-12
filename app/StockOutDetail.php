<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOutDetail extends Model
{
    protected $table = 'stock_out_details';

    public $timestamps = false;

    protected $fillable = [
        'stock_out_id',
        'product_id',
        'quantity',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function stockOut()
    {
        return $this->belongsTo(StockOut::class, 'stock_out_id');
    }

    public function product()
    {
        return $this->belongsTo(Inventory::class, 'product_id');
    }
}
