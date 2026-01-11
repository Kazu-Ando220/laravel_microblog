<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $blogs = [
            [
                'user_id' => 1,
                'title' => '1回目の投稿',
                'content' => 'testuser1の1つ目の投稿です。',
            ],
            [
                'user_id' => 1,
                'title' => '2回目の投稿',
                'content' => 'testuser1の2つ目の投稿です。',
            ],
            [
                'user_id' => 2,
                'title' => '1回目の投稿',
                'content' => 'testuser2の1つ目の投稿です。',
            ],
            [
                'user_id' => 2,
                'title' => '2回目の投稿',
                'content' => 'testuser2の2つ目の投稿です。',
            ],
            [
                'user_id' => 3,
                'title' => '1回目の投稿',
                'content' => 'testuser3の1つ目の投稿です。',
            ],
            [
                'user_id' => 3,
                'title' => '2回目の投稿',
                'content' => 'testuser3の2つ目の投稿です。',
            ],
        ];
        
        foreach($blogs as $blog){
            DB::table('blogs')->insert($blog);
        }
    }
}