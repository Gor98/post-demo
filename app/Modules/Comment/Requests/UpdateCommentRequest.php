<?php


namespace App\Modules\Comment\Requests;

use App\Common\Bases\BaseRequest;
use App\Modules\Comment\Models\Comment;

/**
 * Class StoreCommentRequest
 * @package App\Modules\Comment\Requests
 */
class UpdateCommentRequest extends BaseRequest
{
    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'body' => 'required|string',
        ];
    }

}
