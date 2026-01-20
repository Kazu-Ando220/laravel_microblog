<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FollowsTableSeeder extends Seeder
{
    public function run(): void
    {
        $follows = [
            ['id' => 1, 'follower_id' => 1, 'followed_id' => 2],
            ['id' => 2, 'follower_id' => 1, 'followed_id' => 3],
            ['id' => 3, 'follower_id' => 2, 'followed_id' => 1],
            ['id' => 4, 'follower_id' => 2, 'followed_id' => 3],
            ['id' => 5, 'follower_id' => 3, 'followed_id' => 1],
            ['id' => 6, 'follower_id' => 4, 'followed_id' => 5],
        ];
        
        foreach($follows as $follow){
            DB::table('follows')->updateOrInsert(
                ['id' => $follow['id']], $follow);
        }
    }
}