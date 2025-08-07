<?php

namespace App\Modules\Post\Controllers;

use App\Common\Bases\Controller;
use App\Common\Exceptions\RepositoryException;
use App\Common\Tools\APIResponse;
use App\Modules\Auth\Models\User;
use App\Modules\Post\Contracts\PostServiceContract;
use App\Modules\Post\Models\Post;
use App\Modules\Post\Requests\PostRequest;
use App\Modules\Post\Requests\StorePostRequest;
use App\Modules\Post\Requests\UpdatePostRequest;
use App\Modules\Post\Resources\PostResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;


/**
 * Class PostController
 * @package App\Modules\Post\Controllers
 */
class PostController extends Controller
{
    /**
     * @param PostServiceContract $postService
     */
    public function __construct(protected PostServiceContract $postService)
    {
    }

    /**
     * @param StorePostRequest $request
     * @return JsonResponse
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        return APIResponse::successResponse(new PostResource($this->postService->store($request)));
    }

    /**
     * @param Post $post
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function remove(Post $post): JsonResponse
    {
        $this->authorize('delete', $post);

        $this->postService->remove($post);

        return APIResponse::successResponse([], '', Response::HTTP_NO_CONTENT);
    }

    /**
     * @param UpdatePostRequest $request
     * @param Post $post
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $this->authorize('update', $post);

        return APIResponse::successResponse(new PostResource($this->postService->update($request, $post)));
    }

    /**
     * @param Post $post
     * @return JsonResponse
     */
    public function show(Post $post): JsonResponse
    {
        return APIResponse::successResponse(new PostResource($post));
    }

    /**
     * @param PostRequest $request
     * @return JsonResponse
     */
    public function all(PostRequest $request): JsonResponse
    {
        return APIResponse::collectionResponse(PostResource::collection($this->postService->all($request)));
    }

    /**
     * @param PostRequest $request
     * @param User $user
     * @return JsonResponse
     * @throws RepositoryException
     */
    public function userPosts(PostRequest $request, User $user): JsonResponse
    {
        return APIResponse::collectionResponse(PostResource::collection($this->postService->userPosts($request, $user)));
    }
}
