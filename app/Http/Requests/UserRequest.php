<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'role_id' => 'required|exists:App\Models\Role,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'name' => 'required|min:3',
            'email' => 'required|email:rfc,dns|unique:users,email,NULL,id,deleted_at,NULL',
            'password' => 'required|min:3',
            'absence_pin' => 'required|digits:6',
            'salary' => Rule::requiredIf($this->has('role_id') && $this->role_id != 1),
            'phone' => 'required|numeric',
            'description' => 'nullable'
        ];
        if ($this->route()[2] != null) {
            $rules['email'] = 'required|email:rfc,dns|unique:users,email,' . $this->route()[2]['id'] . ',id,deleted_at,NULL';
            $rules['password'] = 'nullable|min:3|confirmed';
            $rules['absence_pin'] = 'nullable|digits:6|confirmed';
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'min' => ':attribute minimal 3 digit',
            'numeric' => ':attribute harus berupa angka',
            'email' => 'Email tidak valid',
            'unique' => 'Email sudah terdaftar',
            'digits' => ':attribute harus 6 digit',
            'mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'profile_image.max' => 'Ukuran maksimal :attribute 5Mb',
            'confirmed' => 'Konfirmasi :attribute Tidak Sesuai'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'role_id' => 'peran',
            'profile_image' => 'foto profil',
            'absence_pin' => 'pin absensi',
            'salary' => 'gaji',
            'phone' => 'telepon'
        ];
    }

}
