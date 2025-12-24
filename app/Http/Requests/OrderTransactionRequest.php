<?php

namespace App\Http\Requests;

use App\Rules\OrderCodeUnique;
use Dingo\Api\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        $rules = [
            'quotation_id' => 'nullable|exists:quotations,id',
            // 'sale_order_number' => ['required', new OrderCodeUnique($this->outlet_id)],
            'customer_id' => 'required|exists:customers,id',
            'user_id' => 'required|exists:users,id',
            'address' => 'required',
            'items' => 'required',
            'surcharge' => 'nullable',
            'shipping_fee' => 'nullable',
            'payment_method_id' => Rule::requiredIf($this->payment_method == 2)
        ];
        if ($this->route()[2] != null) {
            $rules['sale_order_number'] = 'required|unique:orders,code,' . $this->route()[2]['id'] . ',id,deleted_at,NULL';
        }
        return $rules;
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
            'payment_method_id' => 'Metode pembayaran',
            'sale_order_number' => 'Nomor Sales Order',
            'quotation_id' => 'Quotation',
            'customer_id' => 'Pelanggan',
            'items' => 'Item',
            'user_id' => 'Pegawai',
            'address' => 'Alamat',
            'surcharge' => 'Biaya tambahan',
            'shipping_fee' => 'Ongkos kirim'
        ];
    }
}
