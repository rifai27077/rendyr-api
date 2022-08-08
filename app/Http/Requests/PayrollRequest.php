<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class PayrollRequest extends FormRequest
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
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'payroll_date' => 'required|date',
            'users' => 'required|array',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'date' => ':attribute harus berupa tanggal',
            'exists' => ':attribute tidak valid',
            'array' => ':attribute harus berupa array'
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'outlet',
            'payroll_date' => 'tanggal penggajian',
            'users' => 'pegawai'
        ];
    }

}
