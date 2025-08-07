<?php

namespace App\Modules\Comment\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class CommentRequest
 * @package App\Modules\Comment\Requests
 */
class CommentRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'orderType' =>  'sometimes|in:asc,desc',
            'orderBy' =>  'sometimes|in:id,created_at',
            'perPage' =>  'sometimes|numeric',
            'page' =>  'sometimes|numeric',
            ];
    }
}
