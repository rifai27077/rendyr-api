<?php

namespace App\Http\Requests;

use App\Rules\EmailIsActive;
use Dingo\Api\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'phone' => 'required|min:10',
            'email' => ['required', 'email:rfc', new EmailIsActive($this->email)],
            'store_type' => 'required',
            'company_name' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'store_type.required' => 'Harap pilih jenis usaha anda',
            'unique' => 'Email ini sudah terdaftar',
            'min' => 'Nomor telepon minimal 10 digit'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'phone' => 'nomor telepon',
            'store_type' => 'jenis usaha',
            'company_name' => 'nama usaha / toko'
        ];
    }

}
