<?php

namespace App\Modules\Comment\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CommentResource
 * @package App\Modules\Comment\Resources
 */
class CommentResource extends JsonResource
{
    /**
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
        ];
    }
}
