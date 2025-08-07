<?php

namespace App\Modules\Post\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class PostRequest
 * @package App\Modules\Post\Requests
 */
class PostRequest extends BaseRequest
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
