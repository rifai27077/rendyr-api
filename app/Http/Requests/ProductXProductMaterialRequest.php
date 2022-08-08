<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ProductXProductMaterialRequest extends FormRequest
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
            'product_material_id' => 'required|exists:App\Models\ProductMaterial,id',
            'product_id' => 'required|exists:App\Models\Product,id',
            'quantity' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'exists' => 'ID :attribute tidak valid'
        ];
    }

    public function attributes(): array
    {
        return [
            'outlet_id' => 'outlet',
            'product_id' => 'produk',
            'product_material_id' => 'bahan baku',
            'quantity' => 'jumlah'
        ];
    }

}
