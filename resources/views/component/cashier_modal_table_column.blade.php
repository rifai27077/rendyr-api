<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

@if ($modal == 'customer')

  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-customer" data-id={{ $data->id }} data-customer-phone="{{ $data->phone }}" data-customer-address="{{ $data->address }}" data-customer-name="{{ $data->name }}" data-customer-type-id={{ $data->customerType->id }} data-customer-type-name="{{ $data->customerType->name }}">Pilih</button>
    
@elseif ($modal == 'order')
    
  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-order" data-is-percent={{ $data->coupon->is_percent }} data-id={{ $data->id }} data-workstate-id={{ $data->workstate_id }} data-coupon-id={{ $data->coupon_id }} data-coupon-name="{{ $data->coupon_name }}" data-coupon-amount="{{ $data->coupon->amount }}" data-customer-id={{ $data->customer_id }} data-customer-name="{{ $data->customer_name }}" data-customer-type-id={{ $data->customer_type_id }}  data-customer-type-name="{{ $data->customer_type_name }}" data-customer-phone="{{ $data->customer->phone }}" data-customer-address="{{ $data->customer->address }}" data-is-delivery={{ $data->is_delivery }} data-agent-id={{ isset($data->orderDelivery->agent_id) ? $data->orderDelivery->agent_id : '' }}>Pilih</button>

@endif



