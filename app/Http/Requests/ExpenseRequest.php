<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class ExpenseRequest extends FormRequest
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
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'explanation' => 'required|min:3',
            'amount' => 'required',
            'fund_resource' => 'required',
            'expense_category_id' => 'required',
            'expense_date' => 'required|date',
            'description' => 'nullable',
        ];
        if ($this->has('expense_category_id') && $this->expense_category_id == 0) {
            $rules['expense_category_name'] = 'required';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'min' => ':attribute minimal 3 digit',
            'numeric' => ':attribute harus berupa angka'
        ];
    }

    public function attributes()
    {
        return [
            'explanation' => 'keterangan',
            'expense_date' => 'tanggal',
            'expense_category_id' => 'kategori',
            'expense_category_name' => 'kategori',
            'amount' => 'jumlah',
            'fund_resource' => 'sumber dana'
        ];
    }

}
