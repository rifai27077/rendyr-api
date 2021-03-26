{{-- Do Not Display for Inventory Page --}}
@if ($url != 'inventory' && $url != 'user' && $url != 'payment-method' && $url != 'bank' && $url != 'uom' && $url != 'subscription-package' && $url != 'reporting' && $url != 'payroll' && $url != 'po' && $url != 'product-statuses' && $url != 'product-room')
  <button class="btn my-1 btn-sm btn-cancel shadow-sm btn-delete" data-page="{{ $url }}" data-action="{{ $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
  <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-purple shadow-sm btn-action"><i class="fas fa-fw fa-edit"></i></a>
@endif

@if ($url == 'po')
    <button class="btn my-1 btn-sm btn-cancel shadow-sm btn-delete" data-page="{{ $url }}" data-action="{{ $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
@endif

@if ($url == 'payment-method' || $url == 'bank' || $url == 'uom' || $url == 'reporting' || $url == 'product' || $url == 'user')
  @if (isset($role_id) && $role_id == '4')
    <button class="btn my-1 btn-sm btn-cancel shadow-sm btn-delete" data-action="{{ $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
    <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-purple shadow-sm btn-action"><i class="fas fa-fw fa-edit"></i></a>
  @endif
@endif

{{-- Display for All --}}
@if ($url != 'reporting' && $url != 'product-statuses' && $url != 'product-room' )
  <a href="detail.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-purple shadow-sm btn-action"><i class="fas fa-fw fa-eye"></i></a>
@endif

@if ($url == 'product-statuses')
<button class="btn my-1 btn-sm btn-purple shadow-sm btn-action" id="onProgres" data-id="{{$data->id}}">Diproses</button>
<button class="btn my-1 btn-sm btn-purple shadow-sm btn-action" id="finish" data-id="{{$data->id}}">Selesai</button>
<button class="btn my-1 btn-sm btn-purple shadow-sm btn-action btn-print-draft" id="print" data-order-id="{{ $data->order->id }}" data-id="{{$data->id}}">Cetak</button>
@endif

@if ($url == 'product-room')
  <input type="checkbox" data-id="{{$data->id}}" name="room">
@endif
