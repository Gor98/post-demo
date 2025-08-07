<?php

namespace App\Modules\Post\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class StorePostRequest
 * @package App\Modules\Post\Requests
 */
class StorePostRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'body' =>  'required|string',
        ];
    }
}
