<?php

namespace App\Http\Requests;

use App\Rules\MarketingReferalCode;
use Dingo\Api\Http\FormRequest;

class ReferalCodeRequest extends FormRequest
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
            'outlet_id' => 'required|exists:outlets,id',
            'marketing_partner_id' => 'required|exists:marketing_partners,id',
            'referal_code' => ['required', new MarketingReferalCode($this->outlet_id)],
            'customer_discount' => 'required|numeric|max:100',
            'marketing_cashback' => 'required|numeric',
            'marketing_cashback_type' => 'required'
        ];
        if ($this->has('marketing_cashback_type') && $this->marketing_cashback_type == 1) {
            $rules['marketing_cashback'] = 'required|numeric|max:100';
        }
        if ($this->route()[2] != null) {
            $rules['referal_code'] = 'required|unique:marketing_referal_codes,referal_code,' . $this->route()[2]['id'] . ',id,outlet_id,' . $this->outlet_id .  ',deleted_at,NULL';
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'unique'  => ':attribute sudah terpakai',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'max' => 'Maksimal 100%'
        ];
    }

    public function attributes(): array
    {
        return [
            'marketing_partner_id' => 'partner marketing',
            'referal_code' => 'kode referal',
            'customer_discount' => 'diskon pelanggan',
            'marketing_cashback' => 'profit share',
        ];
    }

}
