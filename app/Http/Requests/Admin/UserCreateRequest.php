<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserCreateRequest extends FormRequest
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
            'email' => 'required|email|unique:users,email', // Bắt buộc, đúng định dạng,
            'phone' => 'required|regex:/^0[0-9]{9}$/',
            'password' => 'required',
            'password_confirmation' => ['required', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Vui lòng không bỏ trống username',

            'address.required' => 'Vui lòng không bỏ trống address',

            'email.required' => 'Vui lòng không bỏ trống email',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại trong hệ thống.',

            'phone.required'  => 'Vui lòng không bỏ trống phone',
            'phone.regex' => 'Số điện thoại không đúng định dạng. Vui lòng nhập đúng 10 số và bắt đầu bằng số 0.',

            'password.required' => 'Vui lòng không bỏ trống password',

            'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu.',
            'password_confirmation.same' => 'Mật khẩu nhập lại không khớp.',
        ];
    }
}
