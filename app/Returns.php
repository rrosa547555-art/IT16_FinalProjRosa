<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Returns extends Model
{

    public $timestamps = false;

    protected $table = 'returns';

    protected $fillable = [
        'product_id',
        'product_out_id',
        'customer_id',
        'return_type',
        'reason',
        'quantity',
        'processed_by',
        'notes',
        'date',
        'archived',
    ];

    protected $casts = [
        'date' => 'date',
        'archived' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(\App\Inventory::class, 'product_id');
    }

    public function sale()
    {
        return $this->belongsTo(\App\ProductOut::class, 'product_out_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Customer::class, 'customer_id');
    }
}
