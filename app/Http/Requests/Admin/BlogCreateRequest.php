<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogCreateRequest extends FormRequest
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

            'content' => 'nullable|string',

            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'          => 'Vui lòng nhập tên sản phẩm',
             
            'content.string' => 'Nội dung phải là chuỗi ký tự hợp lệ.',
            
            'images.*.required'      => 'Vui lòng không để trống ảnh',
            'images.*.image'         => 'Tệp tải lên phải là hình ảnh',
            'images.*.mimes'         => 'Ảnh phải có định dạng jpeg, png, jpg, gif hoặc webp',
            'images.*.max'           => 'Ảnh không được lớn hơn 2MB',
        ];
    }
}
