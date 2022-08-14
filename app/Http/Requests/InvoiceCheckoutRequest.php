<?php

namespace App\Http\Requests;

use App\Helpers\Constant;
use Dingo\Api\Http\FormRequest;

class InvoiceCheckoutRequest extends FormRequest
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
        $rules = [];
        if ($this->payment_method_id == Constant::$PAYMENT_TRANSFER) {
            $rules['bank_account'] = 'required|exists:\App\Models\PaymentMethod,id';
        } else if ($this->payment_method_id == Constant::$PAYMENT_EDC) {
            $rules['bank_id'] = 'required|exists:\App\Models\Bank,id';
            $rules['struct_edc'] = 'required';
            $rules['card_type'] = 'required';
            $rules['card_number'] = 'required|numeric';
        } else if ($this->payment_method_id == Constant::$PAYMENT_EWALLET) {
            $rules['e_wallet_id'] = 'required';
        } else if ($this->payment_method_id == Constant::$PAYMENT_TRANSFER) {
            $rules['other_payment_method'] = 'required';
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute harus diisi',
            'exists' => ':attribute tidak valid',
            'numeric' => ':attribute harus berupa angka',
        ];
    }

    public function attributes(): array
    {
        return [
            'bank_id' => 'Bank',
            'bank_account' => 'Rekening',
            'e_wallet_id' => 'E-wallet',
            'struct_edc' => 'No struk',
            'card_type' => 'Jenis kartu',
            'card_number' => 'No kartu',
            'other_payment_method' => 'Metode pembayaran'
        ];
    }

}
