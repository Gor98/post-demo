<?php


namespace App\Modules\Comment\Requests;

use App\Common\Bases\BaseRequest;

/**
 * Class StoreCommentRequest
 * @package App\Modules\Comment\Requests
 */
class StoreCommentRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'post_id' => 'required|exists:posts,id',
            'body' => 'required|string',
        ];
    }

}
