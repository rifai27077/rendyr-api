<?php

namespace App\Http\Requests;

use App\Models\MarketingPartner;
use App\Rules\EmailUnique;
use Dingo\Api\Http\FormRequest;

class MarketingPartnerRequest extends FormRequest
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
        $rules = [
            'outlet_id' => 'required|exists:outlets,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'email' => ['required', 'email:rfc,dns', new EmailUnique($this->outlet_id, new MarketingPartner())],
            'name' => 'required|string',
            'phone' => 'required|numeric',
        ];
        if ($this->route()[2] != null) {
            $rules['email'] = 'required|email:rfc,dns|unique:marketing_partners,email,' . $this->route()[2]['id'] . ',id,deleted_at,NULL';
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'email' => 'Email tidak valid',
            'unique' => 'Email sudah terdaftar',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'profile_image.max' => 'Ukuran maksimal :attribute 5Mb'
        ];
    }

    public function attributes(): array
    {
        return [
            'profile_image' => 'foto profil',
            'name' => 'nama',
            'phone' => 'telepon'
        ];
    }

}
