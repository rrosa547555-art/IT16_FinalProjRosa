<?php

namespace App;

use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
	use Notifiable;

	public $timestamps = false;

	public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordNotification($token));
}

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array
	 */
	protected $fillable = [
    'employee_id',
    'name',
    'email',
    'password',
    'role',
    'date_joined',
    'mfa_code',
    'mfa_expires_at',
];


	/**
	 * The attributes that should be hidden for arrays.
	 *
	 * @var array
	 */
	protected $hidden = [
		'password', 'remember_token',
	];

	/**
	 * Boot method to auto-set date_joined if not provided
	 */

	public function employee()
{
    return $this->belongsTo(Employee::class);
}

	protected static function boot()
	{
		parent::boot();

		// Automatically set date_joined to today if not provided
		static::creating(function ($user) {
			if (empty($user->date_joined)) {
				$user->date_joined = date('Y-m-d');
			}
		});

		

	
	}
}