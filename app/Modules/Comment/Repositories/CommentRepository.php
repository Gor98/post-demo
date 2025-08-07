<?php

namespace App\Modules\Comment\Repositories;

use App\Common\Bases\Repository;
use App\Modules\Comment\Models\Comment;

/**
 * Class CommentRepository
 * @package App\Modules\Comment\Repositories
 */
class CommentRepository extends Repository
{
    /**
     * @var array
     */
    protected array $fillable = [
        'post_id',
        'user_id',
        'body'
    ];

    /**
     * @return string
     */
    protected function model(): string
    {
        return Comment::class;
    }
}
