<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SetOutletQrCodeRequest extends FormRequest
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
            'url' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'harap isi url untuk kode QR'
        ];
    }

}
