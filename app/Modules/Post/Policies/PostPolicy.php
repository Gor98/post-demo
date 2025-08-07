<?php

namespace App\Modules\Post\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Post\Models\Post;

class PostPolicy
{
    /**
     * @param User $user
     * @param Post $post
     * @return bool
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    /**
     * @param User $user
     * @param Post $post
     * @return bool
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
