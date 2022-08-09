<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ProductMaterialRequest extends FormRequest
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
            'name' => 'required|min:3',
            'min_stock' => 'required|numeric|min:1',
            'unit_price' => 'required',
            'description' => 'nullable'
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
            'name' => 'nama',
            'min_stock' => 'stok minimal',
            'unit_price' => 'harga satuan'
        ];
    }

}
