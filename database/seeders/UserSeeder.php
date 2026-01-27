<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;




namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;   // ✅ مهم جدًا
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Faysal',
            'email' => 'faysal@gmail.com',
            'password' => Hash::make('123456789'),
        ]);

        // DB::table('users')->insert([

        //     'name' => 'faysal',
        //     'email' => 'faysal@gmail.com',
        //     'password' => Hash::make('123456789'),
        // ]);
    }
}