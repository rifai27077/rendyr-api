<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SendResetPasswordEmailRequest extends FormRequest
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
            'email' => 'required|email:rfc,dns|exists:users,email'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'email harus diisi',
            'email' => 'email tidak valid',
            'exists' => 'email tidak terdaftar'
        ];
    }

}
