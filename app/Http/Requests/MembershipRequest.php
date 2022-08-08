<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class MembershipRequest extends FormRequest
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
            'customers' => 'required|array',
            'membership_type_id' => 'required|exists:membership_types,id',
            'registration_date' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'customers.required' => 'Harap pilih pelanggan',
            'customers.array' => 'Tipe data pelanggan tidak valid',
            'membership_type_id.required' => 'Harap pilih tipe member',
            'membership_type_id.exists' => 'tipe member tidak valid',
            'registration_date.required' => 'tanggal daftar tidak boleh kosong'
        ];
    }

    public function attributes(): array
    {
        return [
            //
        ];
    }

}
