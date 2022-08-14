<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ProductVarianceRequest extends FormRequest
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
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'min' => ':attribute minimal 3 digit',
            'exists' => 'ID :attribute tidak valid'
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'outlet',
            'name' => 'nama varian'
        ];
    }

}
