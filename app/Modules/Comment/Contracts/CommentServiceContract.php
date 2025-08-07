<?php

namespace App\Modules\Comment\Contracts;

use App\Modules\Comment\Requests\StoreCommentRequest;
use App\Modules\Comment\Requests\UpdateCommentRequest;
use App\Modules\Comment\Models\Comment;
use Illuminate\Database\Eloquent\Model;

/**
 * Interface CommentServiceContract
 * @package App\Modules\Comment\Contracts
 */
interface CommentServiceContract
{
    /**
     * @param StoreCommentRequest $request
     * @return Comment
     */
    public function store(StoreCommentRequest $request): Comment;

    /**
     * @param Comment $comment
     * @return void
     */
    public function remove(Comment $comment): void;

    /**
     * @param UpdateCommentRequest $request
     * @param Comment $comment
     * @return Model
     */
    public function update(UpdateCommentRequest $request, Comment $comment): Model;
}
