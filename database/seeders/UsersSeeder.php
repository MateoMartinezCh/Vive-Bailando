<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->id = 1;
        $user->name = 'Mateo';
        $user->surnames = 'Martínez Chazarra';
        $user->email = 'mateo@mateo.com';
        $user->password = '$2y$10$KJ6rDGVZnPGaTHr5t1nhLeTZExaFeWeeV9.m0X4QoJdL9kGI1AT5O';
        $user->theme = 'dark';
        $user->save();
    }
}
