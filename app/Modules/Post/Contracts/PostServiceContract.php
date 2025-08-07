<?php

namespace App\Modules\Post\Contracts;

use App\Modules\Post\Models\Post;
use App\Modules\Post\Requests\PostRequest;
use App\Modules\Post\Requests\StorePostRequest;
use App\Modules\Post\Requests\UpdatePostRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface PostServiceContract
 * @package App\Modules\Post\Contracts
 */
interface PostServiceContract
{
    /**
     * @param StorePostRequest $request
     * @return Post
     */
    public function store(StorePostRequest $request): Post;

    /**
     * @param Post $post
     * @return void
     */
    public function remove(Post $post): void;

    /**
     * @param UpdatePostRequest $request
     * @param Post $post
     * @return Model
     */
    public function update(UpdatePostRequest $request, Post $post): Model;

    /**
     * @param PostRequest $request
     * @return LengthAwarePaginator
     */
    public function all(PostRequest $request): LengthAwarePaginator;
}
