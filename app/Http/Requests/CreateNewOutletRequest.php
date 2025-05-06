<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class CreateNewOutletRequest extends FormRequest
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
        $rules = [
            'company_id' => 'required|numeric|exists:App\Models\Company,id',
            'name' => 'required|min:3|regex:/^[a-zA-Z0-9\s.,-]+$/',
            'store_type' => 'required',
            'phone' => 'required|numeric',
            'city_id' => 'required|exists:App\Models\Region,id',
            'province_id' => 'required|exists:App\Models\Region,id',
            'address' => 'required|min:3|regex:/^[a-zA-Z0-9\s.,-]+$/',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'description' => 'nullable|regex:/^[a-zA-Z0-9\s.,-]+$/',
            'outlet_pin' => 'required|numeric|digits:6|confirmed'
        ];
        if ($this->route()[2] != null) {
            $rules['outlet_pin'] = 'nullable';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal :attribute 5Mb',
            'digits' => ':attribute harus memiliki panjang 6 karakter',
            'confirmed' => 'Konfirmasi :attribute Tidak Sesuai',
            'exists' => ':attribute tidak terdaftar di sistem',
            'regex' => 'format :attribute tidak valid'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nama',
            'phone' => 'Telepon',
            'address' => 'Alamat',
            'store_type' => 'Jenis Usaha',
            'image' => 'Gambar',
            'outlet_pin' => 'Pin outlet',
            'city_id' => 'Kota / Kabupaten',
            'province_id' => 'Provinsi'
        ];
    }
}
