<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'is_archived'];
    
    protected $casts = [
        'is_archived' => 'boolean'
    ];
}
