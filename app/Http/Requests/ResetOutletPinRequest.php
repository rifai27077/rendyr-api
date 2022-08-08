<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ResetOutletPinRequest extends FormRequest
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
            'outlet_pin' => 'required|numeric|digits:6|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute harus diisi',
            'digits' => ':attribute harus memiliki panjang 6 karakter',
            'confirmed' => 'Konfirmasi :attribute Tidak Sesuai'
        ];
    }

    public function attributes()
    {
        return [
            'verification_code' => 'Kode verifikasi',
            'outlet_pin' => 'Pin outlet'
        ];
    }

}
