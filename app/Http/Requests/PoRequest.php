<?php

namespace App\Http\Requests;

use App\Rules\QuantityIsDecimal;
use Dingo\Api\Http\FormRequest;

class PoRequest extends FormRequest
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
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'supplier_id' => 'nullable|exists:App\Models\Supplier,id',
            'product_material_id' => 'required|numeric|exists:App\Models\ProductMaterial,id',
            'payment_method_id' => 'required',
            'po_date' => 'required|date',
            'total_price' => 'required',
            'quantity' => ['required', 'numeric', new QuantityIsDecimal($this->product_material_id)],
            'po_number' => 'nullable',
            'unit_price' => 'nullable',
        ];
    }
//  
    public function messages()
    {
        return [
            'date' => ':attribute harus berupa tanggal',
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'exists' => 'ID data :attribute tidak valid'
        ];
    }

    public function attributes()
    {
        return [
            'total_price' => 'total pembelian',
            'product_material_id' => 'bahan baku',
            'payment_method_id' => 'sumber dana',
            'supplier_id' => 'supplier',
            'po_date' => 'tanggal',
            'quantity' => 'jumlah'
        ];
    }
}
