<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create(['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => bcrypt('password'), 'role' => 'admin']);
        User::create(['name' => 'Staff One', 'email' => 'staff@gmail.com', 'password' => bcrypt('password'), 'role' => 'staff']);
        User::create(['name' => 'Client One', 'email' => 'client@gmail.com', 'password' => bcrypt('password'), 'role' => 'client']);
    }
}