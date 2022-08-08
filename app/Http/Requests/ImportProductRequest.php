<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ImportProductRequest extends FormRequest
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
            'file' => 'required|mimes:csv,txt,xlsx|max:4096'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'mimes' => ':attribute harus berformat csv atau xlsx',
            'max' => 'Ukuran maksimal :attribute 4Mb'
        ];
    }

    public function attributes(): array
    {
        return [
            'file' => 'File',
            'outlet_id' => 'Outlet'
        ];
    }

}
