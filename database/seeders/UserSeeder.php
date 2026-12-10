<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
           [
                'name' => 'Admin Admin',
                'username' => 'admin',
                'rule' => 'admin',
                'status' => 'active',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('123456789'),
           ],
            [
                'name' => 'Vendor Vendor',
                'username' => 'vendor',
                'rule' => 'vendor',
                'status' => 'active',
                'email' => 'vendor@gmail.com',
                'password' => bcrypt('123456789'),
            ],
            [
                'name' => 'User User',
                'username' => 'user',
                'rule' => 'user',
                'status' => 'active',
                'email' => 'user@gmail.com',
                'password' => bcrypt('123456789'),
            ]
        ]);//
    }
}
