<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class SellingReturnRequest extends FormRequest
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
            'returnDate' => 'required',
            'reason' => 'required',
            'solution' => 'required',
            'item_return' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attibute harus berupa angka',
            'min' => ':attribute minimal 3 digit',
        ];
    }

    public function attributes(): array
    {
        return [
            'returnDate' => 'Tanggal Retur',
            'reason' => 'Sebab Retur',
            'solution' => 'Klaim Retur',
            'item_return' => 'Item Order'
        ];
    }

}
