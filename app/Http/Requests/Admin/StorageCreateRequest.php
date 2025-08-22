<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorageCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'slug' => 'required|unique:storage',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng không bỏ trống tên',
            'slug.required' => 'Vui lòng không bỏ trống tên',
            'slug.unique' => 'Trường này đã bị trùng',
        ];
    }
}
