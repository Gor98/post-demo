<?php

namespace Database\Factories\Modules\Post\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Post\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class PostFactory
 * @package Database\Factories
 */
class PostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'body' => $this->faker->paragraph,
        ];
    }
}
