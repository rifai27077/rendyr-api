<?php

namespace App\Http\Requests;

use Dingo\Api\Http\FormRequest;

class PickupAndDeliveryOrderRequest extends FormRequest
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
        // pickup rules
        $pickupRules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'order_id' => 'nullable|exists:App\Models\Order,id',
            'workstate_id' => 'nullable|exists:App\Models\Workstate,id',
            'user_id' => 'nullable|exists:App\Models\User,id',
            'customer_id' => 'nullable|exists:App\Models\Customer,id',
            'customer_name' => 'required',
            'customer_address' => 'required|min:5',
            'customer_phone' => 'required|numeric|digits_between:1,15',
            'vehicle_id' => 'nullable|exists:App\Models\Vehicle,id',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'item_type_id' => 'required|exists:App\Models\PickupItemType,id',
            'pickup_image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
        ];
        $deliveryRules = [
            'delivery_customer_id' => 'required|exists:App\Models\Customer,id',
            'delivery_customer_name' => 'required',
            'delivery_customer_phone' => 'required|numeric|digits_between:1,15',
            'delivery_customer_address' => 'required|min:5',
            'delivery_vehicle_id' => 'nullable|exists:App\Models\Vehicle,id',
            'delivery_description' => 'nullable',
            'agent_id' => 'nullable|exists:App\Models\User,id',
            'postal_fee' => 'nullable|numeric',
            'city' => 'required',
            'no_shipping' => 'numeric'
        ];
        if ($this->has('is_delivery') && $this->is_delivery == 1)
            return array_merge($pickupRules, $deliveryRules);
        return $pickupRules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'date' => ':attribute harus berupa tanggal',
            'exists' => ':attribute tidak valid',
            'numeric' => ':attibute harus berupa angka',
            'digits_between' => 'Panjang maksimal Telepon 15 digit',
            'pickup_image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'email' => 'Kolom :attribute harus berupa email',
            'pickup_image.max' => 'Ukuran maksimal :attribute 5Mb',
        ];
    }

    public function attributes()
    {
        return [
            // pickup
            'outlet_id' => 'Outlet',
            'order_id' => 'ID Order',
            'workstate_id' => 'Status',
            'user_id' => 'Staf Kurir',
            'customer_id' => 'ID Pelanggan',
            'customer_name' => 'Nama Pelanggan',
            'customer_phone' => 'Telepon Pelanggan',
            'customer_email' => 'Email Pelanggan',
            'vehicle_id' => 'ID Kendaraan',
            'customer_phone' => 'Telepon',
            'customer_address' => 'Alamat Penerima',
            'pickup_date' => 'Tanggal Jemput',
            'pickup_time' => 'Waktu Jemput',
            'image' => 'Gambar',
            'item_type_id' => 'Jenis Barang',
            // delivery
            'delivery_customer_id' => 'ID penerima',
            'delivery_customer_name' => 'Nama penerima',
            'delivery_customer_phone' => 'Telepon penerima',
            'delivery_customer_email' => 'Email penerima',
            'delivery_customer_address' => 'Alamat penerima',
            'delivery_vehicle_id' => 'ID kendaraan',
            'delivery_description' => 'Catatan',
            'agent_id' => 'ID Staf Kurir',
            'postal_fee' => 'Ongkos kirim',
            'city' => 'Kota',
            'no_shipping' => 'Nomor pengiriman',
        ];
    }
}
