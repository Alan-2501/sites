<?php

namespace App\Sites\Http\Requests;

use App\Sites\Models\Site;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:255'],
            'slug'      => ['required', 'string', 'max:255', Rule::unique(Site::class, 'slug')],
            'is_active' => ['boolean'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);

        if (is_array($data) && ! isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        return $data;
    }
}
