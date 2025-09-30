<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'rozmeenali413@gmail.com',
            'password' => bcrypt('123456'), // yahan apna password dal lo
        ]);
    }
}
