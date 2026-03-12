<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'address', 'email', 'phone', 'archived'];

    protected $hidden = ['created_at', 'updated_at'];
    
}
