<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductIn extends Model
{

    public $timestamps = false;

    protected $table = 'product_in';

    protected $fillable = [
        'supplier_id',
        'date',
        'processed_by',
        'archived'
    ];

    /* ================= RELATIONSHIPS ================= */

    public function details()
    {
        return $this->hasMany(ProductInDetail::class, 'product_in_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
