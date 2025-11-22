<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'student',
            'email' => 'student@gmail.com',
            'password' => bcrypt(123456789),
            'roles' => 'student',
        ]);

        User::create([
            'name' => 'instructor',
            'email' => 'instructor@gmail.com',
            'password' => bcrypt(123456789),
            'roles' => 'instructor',
        ]);
    }
}
