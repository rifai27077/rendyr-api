{{-- Do Not Display for Inventory Page --}}
@if ($url != 'inventory' && $url != 'user' && $url != 'payment-method' && $url != 'bank' && $url != 'uom' && $url != 'subscription-package')
  <button class="btn my-1 btn-sm btn-cyan btn-delete" data-action="{{ $_SERVER['HTTP_HOST'] . '/' . $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
  <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan btn-action"><i class="fas fa-fw fa-edit"></i></a>
@endif

@if ($url == 'payment-method' || $url == 'bank' || $url = 'uom')
  @if (isset($role_id) && $role_id == '4')
    <button class="btn my-1 btn-sm btn-cyan btn-delete" data-action="{{ $_SERVER['HTTP_HOST'] . '/' . $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
    <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan btn-action"><i class="fas fa-fw fa-edit"></i></a>
  @endif
@endif

{{-- Display for All --}}
<a href="detail.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan btn-action"><i class="fas fa-fw fa-eye"></i></a>