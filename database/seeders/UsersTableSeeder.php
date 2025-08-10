<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // DB::table('users')->insert([
        //     'name' => 'Muhammad Shakil',
        //     'email' => 'muhammadshakil@4d.com',
        //     'password' => Hash::make('password')
        //    ]);

        DB::table('users')->insert([
            'name' => 'Muhammad ',
            'email' => 'muhammad@4d.com',
            'password' => Hash::make('123456')
           ]);
    }
}
