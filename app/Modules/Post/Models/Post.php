<?php

namespace App\Modules\Post\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Comment\Models\Comment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Post
 * @package App\Modules\Post\Models
 */
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'comment_id',
        'body',
    ];

    /**
     * @return HasMany
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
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
}

