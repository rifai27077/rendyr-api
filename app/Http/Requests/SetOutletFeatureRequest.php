<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SetOutletFeatureRequest extends FormRequest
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
            'checked' => 'required',
            'feature_preset' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong'
        ];
    }

    public function attributes(): array
    {
        return [
            'feature_preset' => 'preset',
            'checked' => 'opsi tercentang'
        ];
    }

}
