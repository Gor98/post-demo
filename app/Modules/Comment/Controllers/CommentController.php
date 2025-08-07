<?php


namespace App\Modules\Comment\Controllers;

use App\Common\Bases\Controller;
use App\Common\Exceptions\RepositoryException;
use App\Common\Tools\APIResponse;
use App\Modules\Auth\Models\User;
use App\Modules\Comment\Models\Comment;
use App\Modules\Comment\Requests\CommentRequest;
use App\Modules\Comment\Requests\StoreCommentRequest;
use App\Modules\Comment\Requests\UpdateCommentRequest;
use App\Modules\Comment\Resources\CommentResource;
use App\Modules\Comment\Contracts\CommentServiceContract;
use App\Modules\Post\Models\Post;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;


/**
 * Class CommentController
 * @package App\Modules\Comment\Controllers
 */
class CommentController extends Controller
{
    /**
     * @param CommentServiceContract $commentService
     */
    public function __construct(protected CommentServiceContract $commentService)
    {
    }

    /**
     * @param StoreCommentRequest $request
     * @return JsonResponse
     */
    public function store(StoreCommentRequest $request): JsonResponse
    {
        return APIResponse::successResponse(new CommentResource($this->commentService->store($request)));
    }

    /**
     * @param UpdateCommentRequest $request
     * @param Comment $comment
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(UpdateCommentRequest $request, Comment $comment): JsonResponse
    {
        $this->authorize('update', $comment);

        return APIResponse::successResponse(new CommentResource($this->commentService->update($request, $comment)));
    }

    /**
     * @param Comment $comment
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function remove(Comment $comment): JsonResponse
    {
        $this->authorize('delete', $comment);

        $this->commentService->remove($comment);

        return APIResponse::successResponse([], '', Response::HTTP_NO_CONTENT);
    }


    /**
     * @param CommentRequest $request
     * @param User $user
     * @return JsonResponse
     * @throws RepositoryException
     */
    public function userComments(CommentRequest $request, User $user): JsonResponse
    {
        return APIResponse::collectionResponse(CommentResource::collection($this->commentService->userComments($request, $user)));
    }

    /**
     * @param CommentRequest $request
     * @param Post $post
     * @return JsonResponse
     * @throws RepositoryException
     */
    public function postComments(CommentRequest $request, Post $post): JsonResponse
    {
        return APIResponse::collectionResponse(CommentResource::collection($this->commentService->postComments($request, $post)));
    }
}
