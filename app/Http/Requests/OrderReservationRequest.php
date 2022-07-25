<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class OrderReservationRequest extends FormRequest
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
            'customer_id' => 'required|numeric',
            'reservation_date' => 'required|date|after:yesterday',
            'time_begin' => 'required',
            'time_end' => 'required',
            'customer_name' => 'required',
            'phone' => 'required|numeric',
            'email' => 'nullable'
        ];
        if ($this->has('save_customer') && $this->save_customer == 1) {
            $rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,NULL,id,deleted_at,NULL';
        } else {
            $rules['email'] = 'nullable';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'after' => ':attribute tidak boleh kemarin',
        ];
    }

    public function attributes()
    {
        return [
            'reservation_date' => 'Tgl reservasi',
            'time_begin' => 'Waktu mulai',
            'time_end' => 'Waktu selesai',
            'customer_name' => 'Nama pelanggan',
            'phone' => 'Telepon'
        ];
    }

}
