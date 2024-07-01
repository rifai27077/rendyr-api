<?php

namespace App\Http\Requests;

use App\Rules\OutletPin;
use Dingo\Api\Http\FormRequest;

class ChangeOutletPinRequest extends FormRequest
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
            'old_password' => ['required', new OutletPin($this->route()[2]['id'])],
            'new_password' => 'required|min:4|different:old_password|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'different' => 'pin baru tidak boleh sama dengan pin lama',
            'confirmed' => 'konfirmasi pin baru tidak sesuai'
        ];
    }

    public function attributes(): array
    {
        return [
            'old_password' => 'pin lama',
            'new_password' => 'pin baru'
        ];
    }

}
