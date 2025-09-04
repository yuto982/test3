<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
        'name' => '山田 太郎',
        'email' => 'yamada@example.com',
        'password' => Hash::make('password123'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    }
}
