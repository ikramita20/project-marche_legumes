<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'ikram',
            'email' => 'ikramsite@gmail.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }
}