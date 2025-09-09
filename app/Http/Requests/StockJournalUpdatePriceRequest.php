<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class StockJournalUpdatePriceRequest extends FormRequest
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
            'source_ref' => 'required',
            // 'quantity' => 'required|numeric',
            'payment_method_id' => 'required',
            'total_price' => 'required',
            'description' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'source_ref.required' => 'Kesalahan data, form tidak mengandung source_ref'
        ];
    }

    public function attributes(): array
    {
        return [
            'quantity' => 'jumlah pembelian',
            'total_price' => 'total pembelian',
            'payment_method_id' => 'sumber dana',
            'description' => 'alasan edit'
        ];
    }

}
