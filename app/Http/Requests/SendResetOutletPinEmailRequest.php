<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SendResetOutletPinEmailRequest extends FormRequest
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
            'required' => 'Email harus diisi',
            'email' => 'Email tidak valid',
            'exists' => 'Email tidak terdaftar di kasair'
        ];
    }

}
