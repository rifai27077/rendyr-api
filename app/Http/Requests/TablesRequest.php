<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class TablesRequest extends FormRequest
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
            'table_amount' => 'required',
            'people_number' => 'required|numeric|min:1',
            'count_per_floor' => 'array|min:2',
            'count_per_floor.*' => 'required|numeric|min:1' 
        ];
        if ($this->has('count_per_floor') && is_array($this->count_per_floor))
            $rules['table_amount'] = 'nullable';
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'min' => 'Kolom :attribute minimal 3 digit',
            'count_per_floor.*.required' => 'tidak boleh kosong',
            'count_per_floor.*.numeric' => 'harus berupa angka',
            'count_per_floor.*.min' => 'angka harus diatas 0'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nama',
            'people_number' => 'jumlah kursi',
            'table_amount' => 'jumlah meja',
        ];
    }
}
