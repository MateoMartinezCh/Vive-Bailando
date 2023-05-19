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
        $user->role = 'ADMIN';
        $user->save();
        $user2 = new User();
        $user2->id = 2;
        $user2->name = 'Samuel';
        $user2->surnames = 'Martínez Chazarra';
        $user2->email = 'samuel@samuel.com';
        $user2->password = '$2y$10$KJ6rDGVZnPGaTHr5t1nhLeTZExaFeWeeV9.m0X4QoJdL9kGI1AT5O';
        $user2->theme = 'light';
        $user->role = 'DANCER';
        $user2->save();
    }
}
