<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 本番環境の場合は、以下の処理をすべてスキップ
        if (app()->environment('production')) {
            return;
        }
        
        $this->call([
            UsersTableSeeder::class,
            BlogsTableSeeder::class,
            FollowsTableSeeder::class,
        ]);
    }
}