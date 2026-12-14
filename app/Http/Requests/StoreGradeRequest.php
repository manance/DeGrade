<?php

namespace App\Http\Requests;

use App\Models\Grade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->teacher !== null;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('grade'))) {
            $this->merge(['grade' => mb_strtolower(trim($this->input('grade')))]);
        }
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'grade'      => ['required', Rule::in(Grade::values())],
        ];
    }

    public function messages(): array
    {
        return [
            'grade.in' => 'Atzīmei jābūt skaitlim no 1 līdz 10 vai "n" (kavējums).',
        ];
    }
}
