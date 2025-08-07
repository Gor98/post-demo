<?php

namespace App\Modules\Comment\Models;

use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Post\Models\Post;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Comment
 * @package App\Modules\Comment\Models
 */
class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'body'
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * @return BelongsTo
     */
    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param $query
     * @param int $userId
     * @return mixed
     */
    public function scopeOfUser($query, int $userId): mixed
    {
        return $query->where('user_id', $userId);
    }

    /**
     * @param $query
     * @param int $postId
     * @return mixed
     */
    public function scopeOfPost($query, int $postId): mixed
    {
        return $query->where('post_id', $postId);
    }
}

