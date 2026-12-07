<?php

namespace Pull\Comments\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Pull\Comments\Models\Comment;

class StoreCommentsRequest extends FormRequest
{
    public function rules(): array
    {
        if ($this->isMethod('POST')) {
            return [
                'commentable_type' => ['required', 'string'],
                'commentable_id'   => ['required', 'integer'],
                'parent_id'        => ['nullable', 'integer', $this->parentBelongsToSameCommentable()],
                'content'          => ['required', 'string'],
            ];
        }

        return [
            'content' => ['sometimes', 'string'],
        ];
    }

    private function parentBelongsToSameCommentable(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if (! $value) {
                return;
            }

            $parent = Comment::find($value);

            if (! $parent) {
                $fail(__('The selected parent comment does not exist.'));

                return;
            }

            if (
                $parent->commentable_type !== $this->input('commentable_type')
                || (int) $parent->commentable_id !== (int) $this->input('commentable_id')
            ) {
                $fail(__('The parent comment must belong to the same commentable.'));
            }
        };
    }
}
