<?php

use Illuminate\Database\Seeder;
use App\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
		DB::table('users')->insert([
            [
                'name'          => 'Manager',
                'email'         => 'rodelo@gmail.com',
                'password'      => bcrypt('rodelorosa'),
				'role'          => 'manager'
            ],
        ]);
    }
}
