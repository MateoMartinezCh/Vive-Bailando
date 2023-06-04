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
        $user->banner_img = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSx5fitQFvbb64IVs1b6EtTRp-eYwT9thoYIrqe78zS6tyMsc3nSHS6iIXg6jMWo2Qqne8&usqp=CAU";
        $user->thumbnail_img = "https://w7.pngwing.com/pngs/855/456/png-transparent-hip-hop-dance-street-dance-breakdancing-dance-studio-dance-miscellaneous-photography-shoe-thumbnail.png";
        $user->password = '$2y$10$KJ6rDGVZnPGaTHr5t1nhLeTZExaFeWeeV9.m0X4QoJdL9kGI1AT5O';
        $user->theme = 'dark';
        $user->role = 'ADMIN';
        $user->save();
        $user2 = new User();
        $user2->id = 2;
        $user2->name = 'Samuel';
        $user2->surnames = 'Martínez Chazarra';
        $user2->email = 'samuel@samuel.com';
        $user2->banner_img = "";
        $user2->thumbnail_img = "";
        $user2->password = '$2y$10$KJ6rDGVZnPGaTHr5t1nhLeTZExaFeWeeV9.m0X4QoJdL9kGI1AT5O';
        $user2->theme = 'light';
        $user->role = 'DANCER';
        $user2->save();
    }
}
