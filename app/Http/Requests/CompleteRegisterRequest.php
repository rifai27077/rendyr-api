<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class CompleteRegisterRequest extends FormRequest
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
            'company_id' => 'required|exists:App\Models\Company,id',
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'user_id' => 'required|exists:App\Models\User,id',
            'city_id' => 'required|exists:App\Models\Region,id',
            'province_id' => 'required|exists:App\Models\Region,id',
            'name' => 'required|min:3',
            'store_type' => 'required',
            'address' => 'required',
            'outlet_pin' => 'required|numeric|digits:6|confirmed'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'digits' => ':attribute harus memiliki panjang 6 karakter',
            'confirmed' => 'Konfirmasi :attribute Tidak Sesuai',
            'exists' => ':attribute tidak terdaftar di sistem'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nama',
            'store_type' => 'Jenis Usaha',
            'outlet_pin' => 'Pin outlet',
            'address' => 'Alamat lengkap',
            'city_id' => 'Kota / Kabupaten',
            'province_id' => 'Provinsi'
        ];
    }
}
