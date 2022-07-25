<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class OrderTransactionRequest extends FormRequest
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
            'quotation_id' => 'nullable|exists:quotations,id',
            'customer_id' => 'required|exists:customers,id',
            'user_id' => 'required|exists:users,id',
            'address' => 'required',
            'surcharge' => 'nullable',
            'shipping_fee' => 'nullable'
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute harus diisi',
            'exists' => 'data tidak valid',
        ];
    }

    public function attributes()
    {
        return [
            'quotation_id' => 'Quotation',
            'customer_id' => 'Pelanggan',
            'user_id' => 'Pegawai',
            'address' => 'Alamat',
            'surcharge' => 'Biaya tambahan',
            'shipping_fee' => 'Ongkos kirim'
        ];
    }

}
