<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class PoMultipleRequest extends FormRequest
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
            'supplier_id' => 'nullable|exists:App\Models\Supplier,id',
            'payment_method_id' => 'required',
            'po_date' => 'required|date',
            'items' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'date' => ':attribute harus berupa tanggal',
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'exists' => 'ID data :attribute tidak valid'
        ];
    }

    public function attributes(): array
    {
        return [
            'total_price' => 'total pembelian',
            'supplier_id' => 'supplier',
            'payment_method_id' => 'sumber dana',
            'items' => 'item',
            'po_date' => 'tanggal',
        ];
    }

}
