<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SetOutletTaxAndDiscountRequest extends FormRequest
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
            'tax_amount' => 'required|numeric|max:99',
            'back_office_tax_amount' => 'required|numeric|max:99',
            // 'membership_discount_amount' => 'required|numeric|max:99'
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'max' => 'Maksimal :attribute tidak boleh melebihi 100%'
        ];
    }

    public function attributes()
    {
        return [
            'tax_amount' => 'Pajak transaksi kasir',
            'back_office_tax_amount' => 'Pajak back office',
            'membership_discount_amount' => 'Diskon pelanggan member'
        ];
    }

}
