<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

@if ($modal == 'customer')

  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-customer" data-id={{ $data->id }} data-customer-phone="{{ $data->phone }}" data-customer-address="{{ $data->address }}" data-customer-name="{{ $data->name }}" data-customer-type-id={{ $data->customerType->id }} data-customer-type-name="{{ $data->customerType->name }}"><i class="far fa-fw fa-check-square"></i></button>
    
@elseif ($modal == 'order')
    
  <button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-order" data-id={{ $data->id }} data-customer-id={{ $data->customer_id }} data-customer-name="{{ $data->customer_name }}" data-customer-type-id={{ $data->customer_type_id }}  data-customer-type-name="{{ $data->customer_type_name }}" data-customer-phone="{{ $data->customer->phone }}" data-customer-address="{{ $data->customer->address }}" data-is-delivery={{ $data->is_delivery }}><i class="far fa-fw fa-check-square"></i></button>

@endif



