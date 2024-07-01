<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ClaimFeeAmountRequest extends FormRequest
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
            'claim_amount' => 'required|numeric'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Harap isi nominal saldo',
            'numeric' => 'Nominal harus berupa angka'
        ];
    }

    public function attributes(): array
    {
        return [
            //
        ];
    }

}
