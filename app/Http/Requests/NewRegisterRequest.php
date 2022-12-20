<?php

namespace App\Http\Requests;

use App\Rules\EmailIsActive;
use Dingo\Api\Http\FormRequest;

class NewRegisterRequest extends FormRequest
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
            'name' => 'required',
            'phone' => 'required|numeric|min:10',
            'email' => ['required', 'email:rfc'],
            'password' => 'required|min:4|confirmed'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'phone.min' => 'Nomor telepon minimal 10 digit',
            'phone.numeric' => 'Nomor telepon harus berupa angka',
            'email' => 'Email tidak valid',
            'password.min' => 'Panjang minimal password 4 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'phone' => 'nomor telepon',            
        ];
    }

}
