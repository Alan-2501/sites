<?php

namespace Pull\Blogs\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Pull\Blogs\Models\Blog;

class StoreBlogsRequest extends FormRequest
{
    public function rules(): array
    {
        // On update, contains the current record's ID to exclude it from the unique check.
        // On create, returns null — ignore has no effect.
        $currentId = $this->route('blog');

        // Required on create, optional on update.
        $namePresence = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'name'        => [$namePresence, 'string', 'max:255', Rule::unique((new Blog)->getTable(), 'name')->ignore($currentId)],
            'description' => ['nullable', 'string'],
            'is_active'   => ['nullable', 'boolean'],
        ];
    }
}
