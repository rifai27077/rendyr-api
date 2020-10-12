<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>
<button class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action btn-check-customer" data-id={{ $data->id }} data-name={{ $data->name }} data-customer-type-id={{ $data->customerType->id }} data-customer-type-name={{ $data->customerType->name }}><i class="far fa-fw fa-check-square"></i></button>

