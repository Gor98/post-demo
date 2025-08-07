<?php

namespace App\Modules\Comment\Services;

use App\Common\Bases\Service;
use App\Common\Exceptions\RepositoryException;
use App\Modules\Auth\Models\User;
use App\Modules\Comment\Contracts\CommentServiceContract;
use App\Modules\Comment\Models\Comment;
use App\Modules\Comment\Repositories\CommentRepository;
use App\Modules\Comment\Requests\CommentRequest;
use App\Modules\Comment\Requests\StoreCommentRequest;
use App\Modules\Comment\Requests\UpdateCommentRequest;
use App\Modules\Post\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CommentService
 * @package App\Modules\Comment\Services
 */
class CommentService extends Service implements CommentServiceContract
{
    /**
     * @param CommentRepository $commentRepository
     */
    public function __construct(protected CommentRepository $commentRepository)
    {
    }

    /**
     * @param StoreCommentRequest $request
     * @return Comment
     * @throws RepositoryException
     */
    public function store(StoreCommentRequest $request): Comment
    {
        return $this->commentRepository->create(array_merge(
            $request->all(), ['user_id' => auth()->id()]
        ));
    }

    /**
     * @param Comment $comment
     * @return void
     * @throws Exception
     */
    public function remove(Comment $comment): void
    {
        $this->commentRepository->delete($comment);
    }

    /**
     * @param UpdateCommentRequest $request
     * @param Comment $comment
     * @return Model
     * @throws RepositoryException
     */
    public function update(UpdateCommentRequest $request, Comment $comment): Model
    {
        return $this->commentRepository->update(['body' => $request->get('body')], $comment);
    }

    /**
     * @throws RepositoryException
     */
    public function userComments(CommentRequest $request, User $user): LengthAwarePaginator
    {
        return $this->commentRepository->sortPaginate(
            ['ofUser' => $user->id],
            [],
            $request->only(['orderType', 'orderBy', 'perPage', 'page'])
        );
    }

    /**
     * @throws RepositoryException
     */
    public function postComments(CommentRequest $request, Post $post): LengthAwarePaginator
    {
        return $this->commentRepository->sortPaginate(
            ['ofPost' => $post->id],
            [],
            $request->only(['orderType', 'orderBy', 'perPage', 'page'])
        );
    }
}
