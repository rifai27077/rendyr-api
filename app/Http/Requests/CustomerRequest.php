<?php

namespace App\Http\Requests;

use App\Models\Customer;
use App\Rules\EmailUnique;
use Dingo\Api\Http\FormRequest;

class CustomerRequest extends FormRequest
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
            'email' => ['nullable', 'email:rfc,dns', new EmailUnique($this->outlet_id, new Customer())],
            'name' => 'required|min:3',
            'phone' => 'required|numeric',
            'customer_type_id' => 'nullable',
            'description' => 'nullable',
            'address' => 'nullable',
        ];
        if ($this->customer_type_id != 0 && $this->customer_type_id != '') {
            $rules['customer_type_id'] = 'nullable|exists:App\Models\CustomerType,id';
        }
        if ($this->route()[2] != null) {
            $rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,' . $this->route()[2]['id'] . ',id,deleted_at,NULL';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attibute harus berupa angka',
            'min' => 'Kolom :attribute minimal 3 digit',
            'email' => 'Kolom :attribute harus berupa email',
            'unique' => 'Email sudah terdaftar'
        ];
    }

    public function attributes()
    {
        return [
            'customer_type_id' => 'tipe pelanggan',
            'name' => 'nama',
            'phone' => 'telepon',
        ];
    }

}
