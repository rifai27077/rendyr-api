<?php

namespace App\Http\Requests;

use App\Rules\CompanyReferalCode;
use Dingo\Api\Http\FormRequest;

class EmailActivationRequest extends FormRequest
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
            'referal_code' => ['nullable', new CompanyReferalCode($this->company_id)],
        ];
    }

    public function messages()
    {
        return [
            'password.required' => 'Password Harus Diisi',
            'password.min' => 'Password Minimal 4 Digit',
            'password.confirmed' => 'Konfirmasi Password Tidak Sesuai'
        ];
    }

}
