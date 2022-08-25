<?php

namespace App\Http\Requests;

use App\Rules\QuotationCode;
use Dingo\Api\Http\FormRequest;

class QuotationRequest extends FormRequest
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
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'code' => ['nullable', new QuotationCode($this->has('outlet_id') ? $this->outlet_id : 0)],
            'customer_id' => 'required|exists:App\Models\Customer,id',
            'order_items' => 'required',
            'payment_method' => 'required',
            'payment_method_id' => 'nullable'
        ];
        if ($this->has('payment_method') && $this->payment_method == '2')
            $rules['payment_method_id'] = 'required';
        if ($this->route()[2] != null)
            $rules['code'] = ['nullable', new QuotationCode($this->has('outlet_id') ? $this->outlet_id : 0, $this->route()[2]['id'])];
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'exists' => 'ID data :attribute tidak valid',
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'Outlet',
            'customer_id' => 'Pelanggan',
            'code' => 'No. Quotation',
            'order_items' => 'Item order',
            'payment_method' => 'Metode pembayaran',
            'payment_method_id' => 'Rekening Bank',
            'address' => 'Alamat Pelanggan'
        ];
    }
}
