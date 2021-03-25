{{-- For Customer Modal --}}
@if ($modal == 'customer')

    <button class="btn my-1 btn-sm btn-teal shadow-sm btn-check-customer" data-customer-id={{ $data->id }}
        data-membership="{{ $data->membership ? $data->membership->id : 'false' }}"
        data-customer-phone="{{ $data->phone }}" data-customer-address="{{ $data->address }}"
        data-customer-name="{{ $data->name }}" data-customer-type-id={{ $data->customerType ? $data->customerType->id : '' }}
        data-customer-type-name="{{ $data->customerType ? $data->customerType->name : '' }}">Pilih</button>


    {{-- For Order Modal --}}
@elseif ($modal == 'order')

    <button class="btn my-1 btn-sm btn-teal shadow-sm btn-check-order" {{-- General Order
        Data --}} data-is-percent={{ $data->coupon->is_percent }} data-id={{ $data->id }}
        data-workstate-id="{{ $data->workstate_id }}" data-coupon-id={{ $data->coupon_id }}
        data-coupon-name="{{ $data->coupon_name }}" data-coupon-amount="{{ $data->coupon->amount }}"
        data-customer-id={{ $data->customer_id }} data-customer-name="{{ $data->customer_name }}"
        data-customer-type-id={{ $data->customer_type_id }} data-customer-type-name="{{ $data->customer_type_name }}"
        data-customer-phone="{{ $data->customer->phone }}" data-customer-address="{{ $data->customer->address }}"
        data-membership="{{ $data->customer->membership ? $data->customer->membership->id : 'false' }}"
        data-agent-id="{{ isset($data->orderDelivery->agent_id) ? $data->orderDelivery->agent_id : '' }}"
        data-order-type-id="{{ $data->order_type_id }}" data-order-type-name="{{ $data->order_type_name }}"
        data-order-type-description="{{ $data->order_type_description }}"
        data-total-after-discount="{{ $data->final_amount }}" data-tax-amount="{{ $data->tax_amount }}"
        data-total-promo-amount="{{ $data->total_promo_amount }}" {{-- Paid Order Data
        (Struct) --}} @if ($data->workstate_id == '2')
        data-outlet-name="{{ $data->outlet->name }}"
        data-outlet-address="{{ $data->outlet->address }}"
        data-struct-date="{{ date('d-m-Y H:i', strtotime($data->payment->created_at)) }}"
        data-struct-number="{{ $data->payment->payment_code }}"
        data-change-amount="{{ $data->payment->change_amount }}"
        data-payment-amount="{{ $data->payment->payment_amount }}"
        data-voucher-name="{{ $data->coupon_name }}"
        data-payment-method-name="{{ $data->payment->payment_method_name }}"
        data-e-wallet-id="{{ $data->payment->e_wallet_id }}"
        data-bank-id="{{ $data->payment->bank_id }}"
        data-other-payment-method="{{ $data->payment->payment_method_id }}"
        {{--
        data-total-after-discount="{{ $data->payment->total_amount - $data->payment->coupon_amount }}"
        data-tax-amount="{{ $data->tax_amount }}"
        data-total-promo-amount="{{ $data->total_promo_amount }}" --}}
@endif

{{-- Order Type Delivery --}}
@if ($data->order_type_id == 3)
    data-agent-id="{{ $data->orderDelivery->agent_id }}"
    data-vehicle-name="{{ $data->orderDelivery->vehicle_name }}"
    data-workstate-name="{{ $data->orderDelivery->workstate_name }}"
    data-delivery-date="{{ $data->orderDelivery->delivery_date }}"
    data-recipient-name="{{ $data->orderDelivery->recipient_name }}"
    data-postal-fee="{{ $data->orderDelivery->postal_fee }}"
    data-address="{{ $data->orderDelivery->address }}"
    data-phone="{{ $data->orderDelivery->phone }}"
    data-city="{{ $data->orderDelivery->city }}"
    data-email="{{ $data->orderDelivery->email }}"
    data-no-shipping="{{ $data->orderDelivery->no_shipping }}"

    {{-- Order Type Bungkus & Ojek Online --}}
@elseif ($data->order_type_id == 2 || $data->order_type_id == 4)
    data-order-name="{{ $data->order_type_description }}"

    {{-- Order Type Jasa / Service --}}
@elseif ($data->order_type_id == 5)
    data-service-workstate-id="{{ $data->orderService->workstate_id }}"
    data-taker-name="{{ $data->orderService->taker_name }}"
    data-take-date="{{ date('Y-m-d', strtotime($data->orderService->take_time)) }}"
    data-take-time="{{ date('H:i', strtotime($data->orderService->take_time)) }}"
    data-receiver-name="{{ $data->orderService->receiver_name }}"
    data-receive-date="{{ date('Y-m-d', strtotime($data->orderService->receive_time)) }}"
    data-receive-time="{{ date('H:i', strtotime($data->orderService->receive_time)) }}"
    data-finish-date="{{ date('Y-m-d', strtotime($data->orderService->finish_time)) }}"
    data-finish-time="{{ date('H:i', strtotime($data->orderService->finish_time)) }}"
    data-service-description="{{ $data->orderService->description }}"

@endif

>Pilih</button>

@if ($data->workstate_id == 1)
<button class="btn my-1 btn-sm btn-teal shadow-sm btn-send-receipt"
{{-- General Order Data --}}
data-is-percent={{ $data->coupon->is_percent }} data-id={{ $data->id }}
data-workstate-id="{{ $data->workstate_id }}" data-coupon-id={{ $data->coupon_id }}
data-coupon-name="{{ $data->coupon_name }}" data-coupon-amount="{{ $data->coupon->amount }}"
data-customer-id={{ $data->customer_id }} data-customer-name="{{ $data->customer_name }}"
data-customer-type-id={{ $data->customer_type_id }} data-customer-type-name="{{ $data->customer_type_name }}"
data-customer-phone="{{ $data->customer->phone }}" data-customer-address="{{ $data->customer->address }}"
data-agent-id="{{ isset($data->orderDelivery->agent_id) ? $data->orderDelivery->agent_id : '' }}"
data-order-type-id="{{ $data->order_type_id }}" data-order-type-name="{{ $data->order_type_name }}"
data-order-type-description="{{ $data->order_type_description }}"
data-total-after-discount="{{ $data->final_amount }}" data-tax-amount="{{ $data->tax_amount }}"
data-total-promo-amount="{{ $data->total_promo_amount }}"
data-order-date="{{ date('d-m-Y', strtotime($data->created_at)) }}"
data-outlet-name="{{ $data->outlet->name }}"
data-outlet-address="{{ $data->outlet->address }}"
{{-- Paid Order Data (Struct) --}}
@if ($data->workstate_id == '2')
  data-struct-date="{{ date('d-m-Y H:i', strtotime($data->payment->created_at)) }}"
  data-struct-number="{{ $data->payment->payment_code }}"
  data-change-amount="{{ $data->payment->change_amount }}"
  data-payment-amount="{{ $data->payment->payment_amount }}"
  data-voucher-name="{{ $data->coupon_name }}"
  data-payment-method-name="{{ $data->payment->payment_method_name }}"
  data-e-wallet-id="{{ $data->payment->e_wallet_id }}"
  data-bank-id="{{ $data->payment->bank_id }}"
  {{--
  data-total-after-discount="{{ $data->payment->total_amount - $data->payment->coupon_amount }}"
  data-tax-amount="{{ $data->tax_amount }}"
  data-total-promo-amount="{{ $data->total_promo_amount }}" --}}
@endif

{{-- Order Type Delivery --}}
@if ($data->order_type_id == 3)
    data-agent-id="{{ $data->orderDelivery->agent_id }}"
    data-vehicle-name="{{ $data->orderDelivery->vehicle_name }}"
    data-workstate-name="{{ $data->orderDelivery->workstate_name }}"
    data-delivery-date="{{ $data->orderDelivery->delivery_date }}"
    data-recipient-name="{{ $data->orderDelivery->recipient_name }}"
    data-postal-fee="{{ $data->orderDelivery->postal_fee }}"
    data-address="{{ $data->orderDelivery->address }}"
    data-phone="{{ $data->orderDelivery->phone }}"
    data-city="{{ $data->orderDelivery->city }}"
    data-email="{{ $data->orderDelivery->email }}"
    data-no-shipping="{{ $data->orderDelivery->no_shipping }}"

    {{-- Order Type Bungkus & Ojek Online --}}
@elseif ($data->order_type_id == 2 || $data->order_type_id == 4)
    data-order-name="{{ $data->order_type_description }}"

    {{-- Order Type Jasa / Service --}}
@elseif ($data->order_type_id == 5)
    data-service-workstate-id="{{ $data->orderService->workstate_id }}"
    data-taker-name="{{ $data->orderService->taker_name }}"
    data-take-date="{{ date('Y-m-d', strtotime($data->orderService->take_time)) }}"
    data-take-time="{{ date('H:i', strtotime($data->orderService->take_time)) }}"
    data-receiver-name="{{ $data->orderService->receiver_name }}"
    data-receive-date="{{ date('Y-m-d', strtotime($data->orderService->receive_date)) }}"
    data-receive-time="{{ date('H:i', strtotime($data->orderService->receive_date)) }}"
    data-finish-date="{{ date('Y-m-d', strtotime($data->orderService->finish_time)) }}"
    data-finish-time="{{ date('H:i', strtotime($data->orderService->finish_time)) }}"
    data-service-description="{{ $data->orderService->description }}"

@endif

{{-- data-toggle="modal"
data-target="#modalTemporaryReceipt" --}}

>Kirim Struk
</button>

<button class="btn my-1 btn-sm btn-teal shadow-sm btn-print-production"
{{-- General Order Data --}}
data-is-percent={{ $data->coupon->is_percent }} data-id={{ $data->id }}
data-workstate-id="{{ $data->workstate_id }}" data-coupon-id={{ $data->coupon_id }}
data-coupon-name="{{ $data->coupon_name }}" data-coupon-amount="{{ $data->coupon->amount }}"
data-customer-id={{ $data->customer_id }} data-customer-name="{{ $data->customer_name }}"
data-customer-type-id={{ $data->customer_type_id }} data-customer-type-name="{{ $data->customer_type_name }}"
data-customer-phone="{{ $data->customer->phone }}" data-customer-address="{{ $data->customer->address }}"
data-agent-id="{{ isset($data->orderDelivery->agent_id) ? $data->orderDelivery->agent_id : '' }}"
data-order-type-id="{{ $data->order_type_id }}" data-order-type-name="{{ $data->order_type_name }}"
data-order-type-description="{{ $data->order_type_description }}"
data-total-after-discount="{{ $data->final_amount }}" data-tax-amount="{{ $data->tax_amount }}"
data-total-promo-amount="{{ $data->total_promo_amount }}"
data-order-date="{{ date('d-m-Y', strtotime($data->created_at)) }}"
data-outlet-name="{{ $data->outlet->name }}"
data-outlet-address="{{ $data->outlet->address }}"
{{-- Paid Order Data (Struct) --}}
@if ($data->workstate_id == '2')
  data-struct-date="{{ date('d-m-Y H:i', strtotime($data->payment->created_at)) }}"
  data-struct-number="{{ $data->payment->payment_code }}"
  data-change-amount="{{ $data->payment->change_amount }}"
  data-payment-amount="{{ $data->payment->payment_amount }}"
  data-voucher-name="{{ $data->coupon_name }}"
  data-payment-method-name="{{ $data->payment->payment_method_name }}"
  data-e-wallet-id="{{ $data->payment->e_wallet_id }}"
  data-bank-id="{{ $data->payment->bank_id }}"
  {{--
  data-total-after-discount="{{ $data->payment->total_amount - $data->payment->coupon_amount }}"
  data-tax-amount="{{ $data->tax_amount }}"
  data-total-promo-amount="{{ $data->total_promo_amount }}" --}}
@endif

{{-- Order Type Delivery --}}
@if ($data->order_type_id == 3)
    data-agent-id="{{ $data->orderDelivery->agent_id }}"
    data-vehicle-name="{{ $data->orderDelivery->vehicle_name }}"
    data-workstate-name="{{ $data->orderDelivery->workstate_name }}"
    data-delivery-date="{{ $data->orderDelivery->delivery_date }}"
    data-recipient-name="{{ $data->orderDelivery->recipient_name }}"
    data-postal-fee="{{ $data->orderDelivery->postal_fee }}"
    data-address="{{ $data->orderDelivery->address }}"
    data-phone="{{ $data->orderDelivery->phone }}"
    data-city="{{ $data->orderDelivery->city }}"
    data-email="{{ $data->orderDelivery->email }}"
    data-no-shipping="{{ $data->orderDelivery->no_shipping }}"

    {{-- Order Type Bungkus & Ojek Online --}}
@elseif ($data->order_type_id == 2 || $data->order_type_id == 4)
    data-order-name="{{ $data->order_type_description }}"

    {{-- Order Type Jasa / Service --}}
@elseif ($data->order_type_id == 5)
    data-service-workstate-id="{{ $data->orderService->workstate_id }}"
    data-taker-name="{{ $data->orderService->taker_name }}"
    data-take-date="{{ date('Y-m-d', strtotime($data->orderService->take_time)) }}"
    data-take-time="{{ date('H:i', strtotime($data->orderService->take_time)) }}"
    data-receiver-name="{{ $data->orderService->receiver_name }}"
    data-receive-date="{{ date('Y-m-d', strtotime($data->orderService->receive_date)) }}"
    data-receive-time="{{ date('H:i', strtotime($data->orderService->receive_date)) }}"
    data-finish-date="{{ date('Y-m-d', strtotime($data->orderService->finish_time)) }}"
    data-finish-time="{{ date('H:i', strtotime($data->orderService->finish_time)) }}"
    data-service-description="{{ $data->orderService->description }}"

@endif

{{-- data-toggle="modal"
data-target="#modalTemporaryReceipt" --}}

>{{ $data->production_room == '1' ? 'Cetak Ke Dapur' : 'Cetak Ke Bar' }}
</button>

@endif

@endif
