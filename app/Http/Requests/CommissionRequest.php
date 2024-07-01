<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class CommissionRequest extends FormRequest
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
            'name' => 'required|max:255',
            'amount' => 'required',
            'is_percent' => 'required',
            'products' => 'required|array',
            'employees' => 'nullable|array',
            'online_resellers' => 'nullable|array'
        ];
        if ($this->has('is_online_reseller') && $this->is_online_reseller == 1) {
            $rules['online_resellers'] = 'required|array';
        } else {
            $rules['employees'] = 'required|array';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'max' => 'panjang maksimal 255 karakter',
            'array' => 'bentuk data tidak valid'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nama',
            'amount' => 'Nominal',
            'is_percent' => 'Tipe Nominal',
            'products' => 'Produk',
            'employees' => 'Pegawai',
            'online_resellers' => 'Online Reseller'
        ];
    }

}
