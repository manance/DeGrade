<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->teacher !== null;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('groups', 'name')->where('school_id', $this->user()->teacher->school_id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Šajā skolā grupa ar šādu nosaukumu jau pastāv.',
        ];
    }
}
