<?php

namespace App\Http\Requests;

use App\Rules\InvoiceNumberUnique;
use Dingo\Api\Http\FormRequest;

class InvoiceRequest extends FormRequest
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
            'invoice_number' => ['required', new InvoiceNumberUnique($this->outlet_id)],
            'order_id' => 'nullable|exists:orders,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'total' => 'nullable',
        ];
        if ($this->route()[2] != null) {
            $rules['invoice_number'] = 'required|unique:invoices,invoice_number,' . $this->route()[2]['id'] . ',id,deleted_at,NULL';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute harus diisi',
            'exists' => 'data tidak valid',
            'date' => ':attribute harus berupa tanggal',
            'after' => ':attribute harus sesudah tanggal invoice'
        ];
    }

    public function attributes()
    {
        return [
            'order_id' => 'Sale order',
            'due_date' => 'Jatuh tempo',
            'invoice_date' => 'Tanggal invoice',
            'total' => 'Total',
        ];
    }
}
