<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ProductMaterialUnitRequest extends FormRequest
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
            'uom_id' => 'required|numeric|exists:App\Models\Uom,id',
            'product_material_id' => 'required|numeric|exists:App\Models\ProductMaterial,id',
            'is_smaller' => 'required|numeric|in:0,1',
            'conversion_value' => 'required|numeric|min:0.000001',
            'unit_price' => 'required|numeric|min:0.01',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'exists' => 'ID :attribute tidak valid'
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'outlet',
            'uom_id' => 'satuan',
            'product_material_id' => 'material',
            'is_smaller' => 'kecil',
            'conversion_value' => 'konversi',
            'unit_price' => 'harga',
        ];
    }

}
