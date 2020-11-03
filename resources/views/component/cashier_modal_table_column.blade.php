<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

@if ($modal == 'customer')

  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-customer" data-id={{ $data->id }} 
    data-customer-phone="{{ $data->phone }}" 
    data-customer-address="{{ $data->address }}" 
    data-customer-name="{{ $data->name }}" 
    data-customer-type-id={{ $data->customerType->id }} 
    data-customer-type-name="{{ $data->customerType->name }}">Pilih</button>
    
@elseif ($modal == 'order')
    
  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-order" 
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
  data-is-delivery={{ $data->is_delivery }} 
  data-agent-id="{{ isset($data->orderDelivery->agent_id) ? $data->orderDelivery->agent_id : '' }}"
  data-outlet-name="{{ $data->outlet->name }}"
  data-outlet-address="{{ $data->outlet->address }}"
  @if ($data->workstate_id == '3')
    data-struct-date="{{ date('d-m-Y H:i', strtotime($data->payment->created_at)) }}"
    data-struct-number="{{ $data->payment->payment_code }}"
    data-change-amount="{{ $data->payment->change_amount }}"
    data-payment-amount="{{ $data->payment->payment_amount }}"
    data-voucher-name="{{ $data->coupon->name }}"
    data-payment-method-name="{{ $data->payment->payment_method_name }}"
    data-total-after-discount="{{ ($data->payment->total_amount - $data->payment->coupon_amount) }}"
  @endif
  data-cashier-name="Andra Yuda">Pilih</button>

@endif