<?php

namespace App\Modules\Post\Services;

use App\Common\Bases\Service;
use App\Common\Exceptions\RepositoryException;
use App\Modules\Auth\Models\User;
use App\Modules\Post\Contracts\PostServiceContract;
use App\Modules\Post\Models\Post;
use App\Modules\Post\Repositories\PostRepository;
use App\Modules\Post\Requests\PostRequest;
use App\Modules\Post\Requests\StorePostRequest;
use App\Modules\Post\Requests\UpdatePostRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class PostService
 * @package App\Modules\Post\Services
 */
class PostService extends Service implements PostServiceContract
{
    /**
     * @param PostRepository $postRepository
     */
    public function __construct(protected PostRepository $postRepository)
    {
    }


    /**
     * @throws RepositoryException
     */
    public function store(StorePostRequest $request): Post
    {
        return $this->postRepository->create(array_merge($request->all(), ['user_id' => auth()->id()]));
    }

    /**
     * @throws \Exception
     */
    public function remove(Post $post): void
    {
        $this->postRepository->delete($post);
    }

    /**
     * @throws RepositoryException
     */
    public function update(UpdatePostRequest $request, Post $post): Model
    {
        return $this->postRepository->update([
            'body' => $request->get('body'),
        ], $post);
    }

    /**
     * @throws RepositoryException
     */
    public function all(PostRequest $request): LengthAwarePaginator
    {
        return $this->postRepository->sortPaginate(
            [],
            [],
            $request->only(['orderType', 'orderBy', 'perPage'])
        );
    }

    /**
     * @throws RepositoryException
     */
    public function userPosts(PostRequest $request, User $user): LengthAwarePaginator
    {
        return $this->postRepository->sortPaginate(
            ['ofUser' => $user->id],
            [],
            $request->only(['orderType', 'orderBy', 'perPage', 'page'])
        );
    }
}
