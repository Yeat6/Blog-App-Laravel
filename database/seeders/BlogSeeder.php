<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory(5)->create()->each(function ($user) {
            $posts = \App\Models\Post::factory(5)->create([
                'user_id' => $user->id
            ]);

            $posts->each(function ($post) {
                \App\Models\Comment::factory(3)->create([
                    'post_id' => $post->id,
                    'user_id' => \App\Models\User::inRandomOrder()->first()->id,
                ]);
            });
        });
    }
}