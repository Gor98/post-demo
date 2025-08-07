<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\User;
use App\Modules\Comment\Models\Comment;
use App\Modules\Post\Models\Post;
use Illuminate\Database\Seeder;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create()->each(function ($user) {
            $posts = Post::factory(3)->create(['user_id' => $user->id]);

            foreach ($posts as $post) {
                Comment::factory(2)->create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                ]);
            }

            Comment::factory(5)->create([
                'user_id' => $user->id,
                'post_id' => Post::inRandomOrder()->first()->id,
            ]);
        });

    }
}
