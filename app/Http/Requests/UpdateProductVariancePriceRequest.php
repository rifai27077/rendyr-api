<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class UpdateProductVariancePriceRequest extends FormRequest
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
            "outlet_id" => 'required|exists:App\Models\Outlet,id',
            "product_variance_id" => 'required|exists:App\Models\ProductVariance,id',
            "product_id" => 'required|exists:App\Models\Product,id',
            "additional_price" => 'required',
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
            'product_variance_id' => 'varian produk',
            'product_id' => 'produk',
            'additional_price' => 'harga tambahan'
        ];
    }

}
