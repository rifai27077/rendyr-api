<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ChangeOutletWebsiteImageRequest extends FormRequest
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
            'image' => 'required|mimes:jpeg,jpg,png|max:5120',
            'image_index' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'harap upload :attribute',
            'max' => 'ukuran maksimal :attribute 5Mb',
            'mimes' => ':attribute harus berformat JPEG, JPG, PNG'
        ];
    }

    public function attributes(): array
    {
        return [
            'image' => 'gambar',
            'image_index' => 'index gambar'
        ];
    }

}
