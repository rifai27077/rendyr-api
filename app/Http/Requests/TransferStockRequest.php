<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class TransferStockRequest extends FormRequest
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
            'destination_outlet_id' => 'required|exists:App\Models\Outlet,id',
            'product_material_id' => 'required|exists:App\Models\ProductMaterial,id',
            'quantity' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
        ];
    }

    public function attributes(): array
    {
        return [
            'outlet_id' => 'outlet',
            'product_material_id' => 'produk',
            'destination_outlet_id' => 'outlet',
            'quantity' => 'jumlah'
        ];
    }

}
