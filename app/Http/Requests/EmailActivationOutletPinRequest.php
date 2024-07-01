<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class EmailActivationOutletPinRequest extends FormRequest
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
            'outlet_pin' => 'required|numeric|digits:6|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Pin outlet harus diisi',
            'digits' => 'Pin outlet harus memiliki panjang 6 karakter',
            'numeric' => 'Pin outlet harus berupa angka',
            'confirmed' => 'Konfirmasi Pin outlet Tidak Sesuai'
        ];
    }

}
