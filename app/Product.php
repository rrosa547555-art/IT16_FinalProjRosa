<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    public $timestamps = false;

    protected $table = 'products';

    /**
     * Mass assignable attributes
     * Added: price, quantity (needed because your controller sets them)
     */
   protected $fillable = [
    'name',
    'description',
    'category_id',
    'is_archived',
    'image',
];


    /**
     * Cast types
     */
    protected $casts = [
        'price' => 'integer',
        'quantity' => 'integer',
        'is_archived' => 'boolean',
    ];

    /**
     * Relationship: Product belongs to Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * NEW: Relationship to Inventory
     * One product = one inventory record
     */
    public function inventory()
    {
        return $this->hasOne(Inventory::class, 'product_id');
    }

    /**
     * OPTIONAL: Accessor - quick way to get quantity from inventory
     * Usage: $product->stock
     */
    public function getStockAttribute()
    {
        return $this->inventory ? $this->inventory->quantity : 0;
    }
}
