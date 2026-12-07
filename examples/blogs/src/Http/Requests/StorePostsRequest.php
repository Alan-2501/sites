<?php

namespace Pull\Blogs\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Pull\Blogs\Models\Post;

class StorePostsRequest extends FormRequest
{
    public function rules(): array
    {
        // On update, contains the current record's ID to exclude it from the unique check.
        // On create, returns null — ignore has no effect.
        $currentId = $this->route('post');

        $blogId = $this->route('blog')->id;

        // Required on create, optional on update.
        $titlePresence = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'title'     => [$titlePresence, 'string', 'max:255', Rule::unique((new Post)->getTable(), 'title')->where('blog_id', $blogId)->ignore($currentId)],
            'content'   => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
