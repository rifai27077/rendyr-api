<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class PickupOrderRequest extends FormRequest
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
            'order_id' => 'nullable|exists:App\Models\Order,id',
            'workstate_id' => 'required|exists:App\Models\Workstate,id',
            'user_id' => 'nullable|exists:App\Models\User,id',
            'customer_id' => 'nullable|exists:App\Models\Customer,id',
            'customer_name' => 'required',
            'customer_address' => 'required',
            'customer_phone' => 'required|numeric|digits_between:1,15',
            'vehicle_id' => 'nullable|exists:App\Models\Vehicle,id',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'item_type_id' => 'nullable|exists:App\Models\PickupItemType,id'
        ];
        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'date' => ':attribute harus berupa tanggal',
            'exists' => ':attribute tidak valid',
            'numeric' => ':attibute harus berupa angka',
            'digits_between' => 'Panjang maksimal Telepon 15 digit',
            'image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',            
            'image.max' => 'Ukuran maksimal :attribute 5Mb',
        ];
    }

    public function attributes()
    {
        return [
            'outlet_id' => 'Outlet',
            'order_id' => 'ID Order',
            'workstate_id' => 'Status',
            'user_id' => 'Staf Kurir',
            'customer_id' => 'ID Pelanggan',
            'customer_name' => 'Nama Pelanggan',
            'customer_phone' => 'Telepon Pelanggan',
            'vehicle_id' => 'ID Kendaraan',
            'customer_phone' => 'Telepon',
            'pickup_date' => 'Tanggal Jemput',
            'pickup_time' => 'Waktu Jemput',
            'image' => 'Gambar',
            'item_type_id' => 'Jenis Barang',
        ];
    }

}
