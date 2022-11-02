<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class LoginSplashScreenRequest extends FormRequest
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
            'image' => 'required|mimes:png,jpg,jpeg|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Gambar tidak boleh kosong',
            'max' => 'Ukuran maksimal gambar 10Mb',
            'mimes' => 'Gambar harus berekstensi PNG, JPG, JPEG'
        ];
    }

}
