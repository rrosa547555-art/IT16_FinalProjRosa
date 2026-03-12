<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{

    public $timestamps = false;

    // explicit table name (you use singular)
    protected $table = 'inventory';

    /**
     * Columns allowed for mass assignment
     */
    protected $fillable = [
        'name',
        'product_id',
        'category_id',
        'supplier_id',    // <- added
        'price',
        'selling_price',
        'image',
        'quantity',
        'is_archived',
    ];

    /**
     * Hide timestamps if you prefer them hidden in arrays
     */
    protected $hidden = ['created_at','updated_at'];

    /**
     * Casts
     */
    protected $casts = [
        // price with two decimal places (keeps cents)
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'is_archived' => 'boolean',
    ];

    /**
     * Relations
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
