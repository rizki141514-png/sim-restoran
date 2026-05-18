<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255', Rule::unique('menus', 'name')->ignore($this->route('menu'))],
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:0',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_available' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama menu wajib diisi.',
            'name.unique'      => 'Nama menu sudah digunakan.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required'   => 'Harga wajib diisi.',
            'price.numeric'    => 'Harga harus berupa angka.',
            'price.min'        => 'Harga tidak boleh negatif.',
            'image.mimes'      => 'Format gambar harus JPG, JPEG, atau PNG.',
            'image.max'        => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
