<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTableRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'table_number' => 'required|string|max:20|unique:tables,table_number',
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
