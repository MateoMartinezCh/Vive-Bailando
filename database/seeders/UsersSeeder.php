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
        $user->description = 'Bailarín profesional el cual lleva 10 años bailando y disfrutando de este mundillo actuando y asistiendo a mil eventos.';
        $user->banner_img = "https://st.depositphotos.com/1018174/2226/i/600/depositphotos_22267941-stock-photo-two-hip-hop-couples-dance.jpg";
        $user->thumbnail_img = "https://w7.pngwing.com/pngs/855/456/png-transparent-hip-hop-dance-street-dance-breakdancing-dance-studio-dance-miscellaneous-photography-shoe-thumbnail.png";
        $user->password = '$2y$10$KJ6rDGVZnPGaTHr5t1nhLeTZExaFeWeeV9.m0X4QoJdL9kGI1AT5O';
        $user->theme = 'dark';
        $user->location = 'Rojales, Alicante';
        $user->role = 'ADMIN';
        $user->save();
        $user2 = new User();
        $user2->id = 2;
        $user2->name = 'Samuel';
        $user2->surnames = 'Martínez Chazarra';
        $user2->email = 'samuel@samuel.com';
        $user2->description = 'Bailarín retirado que ya solo baila muy de vez en cuando';
        $user2->location = 'Algorfa, Alicante';
        $user2->banner_img = "";
        $user2->thumbnail_img = "";
        $user2->password = '$2y$10$KJ6rDGVZnPGaTHr5t1nhLeTZExaFeWeeV9.m0X4QoJdL9kGI1AT5O';
        $user2->theme = 'light';
        $user->role = 'DANCER';
        $user2->save();
    }
}
