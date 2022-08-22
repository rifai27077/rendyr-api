<?php

namespace App\Http\Requests;

use App\Rules\ProductCode;
use Dingo\Api\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'product_category_id' => 'required|exists:App\Models\ProductCategory,id',
            'code' => ['nullable', new ProductCode($this->has('outlet_id') ? $this->outlet_id : 0)],
            'uom_id' => 'required|exists:uom,id',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'name' => 'required|max:255',
            'sales_price' => 'required',
            'unit_price' => 'nullable',
            'expired_date' => 'nullable',
            'description' => 'nullable',
            'bundle_data' => 'nullable'
        ];
        if ($this->has('is_bundle') && $this->is_bundle == 1) {
            $rules['bundle_data'] = 'required';
        }
        if ($this->route()[2] != null) {
            $rules['code'] = ['nullable', new ProductCode($this->has('outlet_id') ? $this->outlet_id : 0, $this->route()[2]['id'])];
            // $rules['code'] = 'nullable|unique:products,code,' . $this->route()[2]['id'] . ',id,outlet_id,' . $this->has('outlet_id') ? $this->outlet_id : 0 . ',deleted_at,NULL';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'bundle_data.required' => 'Harap pilih produk :attribute',
            'product_image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'product_image.max' => 'Ukuran maksimal :attribute 5Mb',
            'exists' => ':attribute tidak valid'
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'Outlet',
            'name' => 'Nama',
            'uom_id' => 'Satuan',
            'product_category_id' => 'Kategori',
            'code' => 'Kode Barcode',
            'product_image' => 'Gambar',
            'sales_price' => 'Harga Jual',
            'bundle_data' => 'anggota bundle'
        ];
    }

}
