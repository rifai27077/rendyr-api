<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class EmailActivationPasswordRequest extends FormRequest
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
            'password' => 'required|min:4|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Password Harus Diisi',
            'min' => 'Password Minimal 4 Digit',
            'confirmed' => 'Konfirmasi Password Tidak Sesuai'
        ];
    }

}
