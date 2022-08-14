<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SetOutletWebsiteMarqueRequest extends FormRequest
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
            'marque' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'marque.required' => 'Kolom ini harus diisi',
            'marque.max' => 'Maksimal 255 Karakter'
        ];
    }

    public function attributes(): array
    {
        return [
            //
        ];
    }

}
