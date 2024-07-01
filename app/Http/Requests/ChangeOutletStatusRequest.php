<?php

namespace App\Http\Requests;

use App\Rules\OutletPin;
use Dingo\Api\Http\FormRequest;

class ChangeOutletStatusRequest extends FormRequest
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
            'status' => 'required',
            'password' => ['required', new OutletPin($this->route()[2]['id'])],
            'actual_cash' => 'nullable'
        ];
        if ($this->has('status') && $this->status == 0)
            $rules['actual_cash'] = 'required';
        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong'
        ];
    }

    public function attributes(): array
    {
        return [
            'actual_cash' => 'Total tunai aktual',
            'password' => 'Pin Outlet'
        ];
    }

}
