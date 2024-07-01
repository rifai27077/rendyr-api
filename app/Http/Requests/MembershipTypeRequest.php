<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;
use Illuminate\Validation\Rule;

class MembershipTypeRequest extends FormRequest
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
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_percent' => 'required|numeric',
            'amount' => 'required',
        ];
        if ($this->has('is_percent')  && $this->is_percent == 1)
            $rules['max_amount'] = Rule::requiredIf($this->is_percent == 1);
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nama',
            'amount' => 'jumlah potongan',
            'is_percent' => 'tipe potongan',
            'max_amount' => 'maksimal potongan',
            'description' => 'deskripsi'
        ];
    }
}
