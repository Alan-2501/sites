<?php

namespace Pull\Comments\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexCommentsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'commentable_type' => ['required', 'string'],
            'commentable_id'   => ['required', 'integer'],
        ];
    }
}
