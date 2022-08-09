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
            'required' => 'nama tidak boleh kosong',
            'min' => 'nama minimal 3 karakter huruf'
        ];
    }

}
