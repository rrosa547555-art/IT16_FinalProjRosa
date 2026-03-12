<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductOut extends Model
{
    protected $table = 'product_out';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'supplier_id',
        'date',
        'archived',
        'price',
        'total',
        'tax',
        'amount_paid',
        'payment_type',
        'payment',      // legacy support
        'change',
        'processed_by',
    ];

    protected $casts = [
        'date' => 'date',
        'archived' => 'boolean',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function details()
    {
        return $this->hasMany(ProductOutDetail::class, 'product_out_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
