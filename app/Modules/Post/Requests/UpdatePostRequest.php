<?php

namespace App\Modules\Post\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class UpdatePostRequest
 * @package App\Modules\Post\Requests
 */
class UpdatePostRequest extends BaseRequest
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
