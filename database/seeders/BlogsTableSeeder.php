<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogsTableSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            ['user_id' => 1, 'content' => 'testuser1の1つ目の投稿です。'],
            ['user_id' => 1, 'content' => 'testuser1の2つ目の投稿です。'],
            ['user_id' => 2, 'content' => 'testuser2の1つ目の投稿です。'],
            ['user_id' => 2, 'content' => 'testuser2の2つ目の投稿です。'],
            ['user_id' => 3, 'content' => 'testuser3の1つ目の投稿です。'],
            ['user_id' => 3, 'content' => 'testuser3の2つ目の投稿です。'],
            ['user_id' => 4, 'content' => 'testuser4の1つ目の投稿です。'],
            ['user_id' => 4, 'content' => 'testuser4の2つ目の投稿です。'],
            ['user_id' => 5, 'content' => 'testuser5の1つ目の投稿です。'],
            ['user_id' => 5, 'content' => 'testuser5の2つ目の投稿です。'],
            ['user_id' => 6, 'content' => 'testuser6の1つ目の投稿です。'],
            ['user_id' => 6, 'content' => 'testuser6の2つ目の投稿です。'],
        ];
        
        foreach($blogs as $blog){
            DB::table('blogs')->updateOrInsert(
                ['content' => $blog['content']],
                [
                    ...$blog,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}