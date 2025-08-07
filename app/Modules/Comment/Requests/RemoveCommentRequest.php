<?php

namespace App\Modules\Comment\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class RemoveCommentRequest
 * @package App\Modules\Comment\Requests
 */
class RemoveCommentRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'comment_id' => 'required|exists:comments,id',
        ];
    }

    public function validationData(): array
    {
        return array_merge($this->route()?->parameters() ?? [], $this->all());
    }
}
