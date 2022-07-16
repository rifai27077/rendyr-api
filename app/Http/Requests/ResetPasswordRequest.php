<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'verification_code' => 'required',
            'password' => 'required|min:4|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute harus diisi',
            'password.min' => 'Password minimal 4 digit',
            'password.confirmed' => 'Konfirmasi password tidak sesuai'
        ];
    }

    public function attributes()
    {
        return [
            'verification_code' => 'kode verifikasi',
            'password' => 'password'
        ];
    }

}
