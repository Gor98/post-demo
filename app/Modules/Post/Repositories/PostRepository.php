<?php

namespace App\Modules\Post\Repositories;

use App\Common\Bases\Repository;
use App\Modules\Post\Models\Post;

/**
 * Class PostRepository
 * @package App\Modules\Post\Repositories
 */
class PostRepository extends Repository
{
    /**
     * @var array
     */
    protected array $fillable = [
        'user_id',
        'comment_id',
        'body',
    ];

    /**
     * @return string
     */
    protected function model(): string
    {
        return Post::class;
    }
}
