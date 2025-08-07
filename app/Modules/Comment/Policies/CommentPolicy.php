<?php

namespace App\Modules\Comment\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Comment\Models\Comment;

class CommentPolicy
{
    /**
     * @param User $user
     * @param Comment $comment
     * @return bool
     */
    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    /**
     * @param User $user
     * @param Comment $comment
     * @return bool
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }
}
