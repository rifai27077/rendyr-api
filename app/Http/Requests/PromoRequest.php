<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;
use PHPUnit\Framework\Constraint\IsTrue;

class PromoRequest extends FormRequest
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
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'promo_type_id' => 'nullable|numeric',
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_percent' => 'required|numeric',
            'amount' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'after' => 'Kolom :attriubute harus sesudah tanggal berlaku'
        ];
    }

    public function attributes(): array
    {
        return [
            'promo_type_id' => 'tipe promo',
            'name' => 'nama',
            'amount' => 'jumlah potongan',
            'is_percent' => 'tipe potongan',
            'start_date' => 'tanggal berlaku',
            'end_date' => 'tanggal kadaluarsa'
        ];
    }

}
