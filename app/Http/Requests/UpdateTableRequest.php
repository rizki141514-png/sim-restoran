<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTableRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'table_number' => ['required', 'string', 'max:20', Rule::unique('tables', 'table_number')->ignore($this->route('table'))],
            'capacity'     => 'required|integer|min:1|max:50',
            'status'       => 'required|in:available,occupied,reserved',
        ];
    }

    public function messages(): array
    {
        return [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique'   => 'Nomor meja sudah digunakan.',
            'capacity.required'     => 'Kapasitas wajib diisi.',
            'capacity.min'          => 'Kapasitas minimal 1 orang.',
        ];
    }
}
