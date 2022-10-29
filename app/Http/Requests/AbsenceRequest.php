<?php

namespace App\Http\Requests;

use App\Rules\UserAbsencePin;
use Dingo\Api\Http\FormRequest;

class AbsenceRequest extends FormRequest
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
            'absence_pin' => ['required', 'numeric', new UserAbsencePin($this->route()[2]['user_id'])],
            'image' => 'required|mimes:jpeg,jpg,png|max:5120',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal :attribute 5Mb',
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'Outlet',
            'image' => 'Gambar',
            'absence_pin' => 'Pin Absensi'
        ];
    }
}
