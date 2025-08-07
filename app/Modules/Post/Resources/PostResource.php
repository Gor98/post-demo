<?php

namespace App\Modules\Post\Resources;

use App\Modules\Comment\Resources\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class PostResource
 * @package App\Modules\Post\Resources
 */
class PostResource extends JsonResource
{
    /**
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
