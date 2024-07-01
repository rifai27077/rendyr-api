<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class PaymentMethodRequest extends FormRequest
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
            'name' => 'required|min:3',
            'description' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'no. rekening tidak boleh kosong',
            'min' => 'no. rekening minimal 3 karakter huruf'
        ];
    }

}
