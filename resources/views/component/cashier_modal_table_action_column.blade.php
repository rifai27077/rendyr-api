<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

{{-- For Customer Modal --}}
@if ($modal == 'customer')

  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-customer" data-id={{ $data->id }} 
    data-customer-phone="{{ $data->phone }}" 
    data-customer-address="{{ $data->address }}" 
    data-customer-name="{{ $data->name }}" 
    data-customer-type-id={{ $data->customerType->id }} 
    data-customer-type-name="{{ $data->customerType->name }}">Pilih</button>
    

{{-- For Order Modal --}}
@elseif ($modal == 'order')
    
  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-order" 

  {{-- General Order Data --}}
  data-is-percent={{ $data->coupon->is_percent }} 
  data-id={{ $data->id }} 
  data-workstate-id={{ $data->workstate_id }} 
  data-coupon-id={{ $data->coupon_id }} 
  data-coupon-name="{{ $data->coupon_name }}" 
  data-coupon-amount="{{ $data->coupon->amount }}" 
  data-customer-id={{ $data->customer_id }} 
  data-customer-name="{{ $data->customer_name }}" 
  data-customer-type-id={{ $data->customer_type_id }} 
  data-customer-type-name="{{ $data->customer_type_name }}" 
  data-customer-phone="{{ $data->customer->phone }}" 
  data-customer-address="{{ $data->customer->address }}" 
  data-agent-id="{{ isset($data->orderDelivery->agent_id) ? $data->orderDelivery->agent_id : '' }}"
  data-order-type-id="{{ $data->order_type_id }}"
  data-order-type-name="{{ $data->order_type_name }}"
  data-order-type-description="{{ $data->order_type_description }}"

  {{-- Paid Order Data --}}
  @if ($data->workstate_id == '2')
    data-outlet-name="{{ $data->outlet->name }}"
    data-outlet-address="{{ $data->outlet->address }}"
    data-struct-date="{{ date('d-m-Y H:i', strtotime($data->payment->created_at)) }}"
    data-struct-number="{{ $data->payment->payment_code }}"
    data-change-amount="{{ $data->payment->change_amount }}"
    data-payment-amount="{{ $data->payment->payment_amount }}"
    data-voucher-name="{{ $data->coupon->name }}"
    data-payment-method-name="{{ $data->payment->payment_method_name }}"
    data-total-after-discount="{{ ($data->payment->total_amount - $data->payment->coupon_amount) }}"
  @endif

  {{-- Order Type Delivery --}}
  @if ($data->order_type_id == 3)
    data-agent-id="{{ $data->orderDelivery->agent_id }}"
    {{-- data-vehicle-name="{{ $data->orderDelivery->vehicle_name }}" --}}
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
    @elif ($data->order_type_id == 2 || $data->order_type_id == 4)
      data-order-name="{{ $data->order_type_description }}"
    @endif

    b:

    {{-- Order Type Jasa / Service --}}
    @elif ($data->order_type_id == 5)
      data-workstate-id="{{ $data->orderService->workstate_id }}"
      data-taker-name="{{ $data->orderService->taker_name }}"
      data-take-date="{{ date('Y-m-d', strtotime($data->orderService->take_time)) }}"
      data-take-time="{{ date('H:i', strtotime($data->orderService->take_time)) }}"
      data-receiver-name="{{ $data->orderService->receiver_name }}"
      data-receive-date="{{ date('Y-m-d', strtotime($data->orderService->receive_date)) }}"
      data-receive-time="{{ date('H:i', strtotime($data->orderService->receive_date)) }}"
      data-finish-date="{{ date('Y-m-d', strtotime($data->orderService->finish_time)) }}"
      data-finish-time="{{ date('H:i', strtotime($data->orderService->finish_time)) }}"
      data-description="{{ $data->orderService->description }}"
    @endif

  @endif

  >Pilih</button>

@endif