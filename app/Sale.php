<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{

    public $timestamps = false;

    protected $fillable = ['name', 'address', 'email', 'phone'];

    protected $hidden = ['created_at','updated_at'];
}
