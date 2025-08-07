<?php

namespace App\Modules\Post\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class RemovePostRequest
 * @package App\Modules\Post\Requests
 */
class RemovePostRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'post_id' => 'required|exists:posts,id',
        ];
    }

    public function validationData(): array
    {
        return array_merge($this->route()?->parameters() ?? [], $this->all());
    }
}
