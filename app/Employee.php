<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{

    public $timestamps = false;

    use SoftDeletes;

    protected $fillable = [
    'first_name',
    'last_name',
    'email',
    'position',
    'phone',
    'address',
    'hired_at'
];


    protected $dates = [
        'hired_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function user()
{
    return $this->hasOne(User::class);
}

}
