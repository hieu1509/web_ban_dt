<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
            'username' => 'required',
            'address' => 'required',
            'email' => 'required|email', // Bắt buộc, đúng định dạng,
            'phone' => 'required|regex:/^0[0-9]{9}$/', // Bắt buộc, đúng định dạng VN,
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Vui lòng không bỏ trống username',

            'address.required' => 'Vui lòng không bỏ trống address',

            'email.required' => 'Vui lòng không bỏ trống email',
            'email.email' => 'Email không đúng định dạng.',
            
            'phone.required'  => 'Vui lòng không bỏ trống phone',
            'phone.regex' => 'Số điện thoại không đúng định dạng. Vui lòng nhập đúng 10 số và bắt đầu bằng số 0.',
        ];
    }
}
