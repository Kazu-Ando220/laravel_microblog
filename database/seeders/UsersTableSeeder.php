<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    
    public function run(): void
    {
        $users = [
            [
                'id' => 1,
                'name' => 'testuser1',
                'password' => Hash::make('password'),
            ],
            [
                'id' => 2,
                'name' => 'testuser2',
                'password' => Hash::make('password'),
            ],
            [
                'id' => 3,
                'name' => 'testuser3',
                'password' => Hash::make('password'),
            ],
            [
                'id' => 4,
                'name' => 'testuser4',
                'password' => Hash::make('password'),
            ],
            [
                'id' => 5,
                'name' => 'testuser5',
                'password' => Hash::make('password'),
            ],
        ];
        
        foreach($users as $user){
            DB::table('users')->insert($user);
        }
    }
}