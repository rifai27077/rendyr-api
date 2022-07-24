<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class CustomerTypeRequest extends FormRequest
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
            'name' => 'required|min:3|max:255',
            'description' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'panjang :attribute minimal 3 karakter',
            'max' => 'panjang :attribute maksimal 255 karakter'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nama',
            'description' => 'Deskripsi'
        ];
    }

}
