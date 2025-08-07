<?php

namespace Database\Factories\Modules\Comment\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Comment\Models\Comment;
use App\Modules\Post\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class CommentFactory
 * @package Database\Factories
 */
class CommentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'body' => $this->faker->sentence,
        ];
    }
}
