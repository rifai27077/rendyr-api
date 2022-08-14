<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class XenditPaymentMethodRequest extends FormRequest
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
            'payment_method_name' => 'required|min:3',
            'url_image' => 'required',
            'category' => 'required',
            'code' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'min' => ':attribute minimal 3 karakter'
        ];
    }

    public function attributes(): array
    {
        return [
            'payment_method_name' => 'nama metode',
            'url_image' => 'link gambar',
            'category' => 'kategori',
            'code' => 'kode'
        ];
    }

}
