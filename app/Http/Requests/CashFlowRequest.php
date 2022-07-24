<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class CashFlowRequest extends FormRequest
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
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_debit' => 'required|numeric',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|date',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:3072'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'Gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal gambar 3Mb'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Keterangan',
            'is_debit' => 'Tipe Keterangan',
            'amount' => 'Jumlah Uang',
            'transaction_date' => 'Tanggal'
        ];
    }

}
