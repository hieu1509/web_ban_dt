<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProCreateRequest extends FormRequest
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
            'name'           => 'required',
            'slug'           => 'required|unique:products,slug',
            'price'          => 'required|numeric|min:0',
            'category_id'    => 'required|exists:categorys,id',

            'variants'             => 'required|array|min:1',
            'variants.*.color_id'   => 'required|exists:color,id',
            'variants.*.ram_id'     => 'required|exists:ram,id',
            'variants.*.storage_id' => 'required|exists:storage,id',
            'variants.*.quantity' => 'required|integer|min:0',

            'short_descrip'  => 'nullable|string',
            'long_descrip'   => 'nullable|string',

            'images'         => 'required|array|min:1',
            'images.*'       => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }


    public function messages(): array
    {
        return [
            'name.required'          => 'Vui lòng nhập tên sản phẩm',
            'slug.required'          => 'Vui lòng nhập slug',
            'slug.unique'            => 'Slug này đã tồn tại',

            'price.required'         => 'Vui lòng nhập giá',
            'price.numeric'          => 'Giá phải là số',
            'price.min'              => 'Giá không được nhỏ hơn 0',

            'category_id.required'   => 'Vui lòng chọn danh mục',
            'category_id.exists'     => 'Danh mục không hợp lệ',

            'variants.required' => 'Cần ít nhất một biến thể',

            'variants.*.color_id.required'   => 'Vui lòng chọn màu sắc cho biến thể',
            'variants.*.color_id.exists'     => 'Màu sắc không hợp lệ',

            'variants.*.ram_id.required'     => 'Vui lòng chọn RAM cho biến thể',
            'variants.*.ram_id.exists'       => 'RAM không hợp lệ',

            'variants.*.storage_id.required' => 'Vui lòng chọn dung lượng cho biến thể',
            'variants.*.storage_id.exists'   => 'Dung lượng không hợp lệ',

            'variants.*.quantity.required' => 'Vui lòng nhập số lượng cho từng biến thể.',
            'variants.*.quantity.integer'  => 'Số lượng phải là một số nguyên.',
            'variants.*.quantity.min'      => 'Số lượng không được nhỏ hơn 0.',

            'short_descrip.string'   => 'Mô tả ngắn phải là một chuỗi',
            'long_descrip.string'    => 'Mô tả chi tiết phải là một chuỗi',

            'images.required' => 'Vui lòng chọn ít nhất một ảnh sản phẩm',
            'images.array'    => 'Dữ liệu ảnh không hợp lệ',
            'images.min'      => 'Cần chọn ít nhất một ảnh',

            'images.*.image'         => 'Tệp tải lên phải là hình ảnh',
            'images.*.mimes'         => 'Ảnh phải có định dạng jpeg, png, jpg, gif hoặc webp',
            'images.*.max'           => 'Ảnh không được lớn hơn 2MB',
        ];
    }
}
