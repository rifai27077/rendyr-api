<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;
use Illuminate\Validation\Rule;

class OutletRequest extends FormRequest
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
            'company_id' => 'required|exists:App\Models\Company,id',
            'name' => 'required|min:3',
            'phone' => 'required|numeric',
            'address' => 'required|min:3',
            'store_type' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'description' => 'nullable',
        ];
        if ($this->route()[2] != null && $this->has('enable_tax')) {
            array_push($rules, [
                'tax_name' => [Rule::requiredIf($this->enable_tax == 1), 'string'],
                'enable_tax' => 'nullable',
                'tax_amount' => [Rule::requiredIf($this->enable_tax == 1), 'numeric', 'min:5'],
                'membership_discount' => 'required',
            ]);
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal gambar 5Mb'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'phone' => 'telepon',
            'store_type' => 'jenis usaha',
            'address' => 'alamat',
            'tax_name' => 'nama pajak',
            'tax_amount' => 'besar pajak',
            'membership_discount' => 'diskon member',
            'image' => 'gambar'
        ];
    }

}
