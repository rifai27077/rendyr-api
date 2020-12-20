{{-- Do Not Display for Inventory Page --}}
@if ($url != 'inventory' && $url != 'user' && $url != 'payment-method' && $url != 'bank' && $url != 'uom' && $url != 'subscription-package' && $url != 'reporting')
  <button class="btn my-1 btn-sm btn-cyan shadow-sm btn-delete" data-action="{{ $_SERVER['HTTP_HOST'] . '/' . $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
  <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan shadow-sm btn-action"><i class="fas fa-fw fa-edit"></i></a>
@endif

@if ($url == 'payment-method' || $url == 'bank' || $url = 'uom' || $url = 'reporting')
  @if (isset($role_id) && $role_id == '4')
    <button class="btn my-1 btn-sm btn-cyan shadow-sm btn-delete" data-action="{{ $_SERVER['HTTP_HOST'] . '/' . $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
    <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan shadow-sm btn-action"><i class="fas fa-fw fa-edit"></i></a>
  @elseif (isset($role_id) && $role_id == '1')
  <a href="absence-detail.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan shadow-sm btn-action"><i class="fas fa-fw fa-eye"></i></a>
  @endif
@endif

{{-- Display for All --}}
@if ($url != 'reporting')
  <a href="detail.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan shadow-sm btn-action"><i class="fas fa-fw fa-eye"></i></a>
@endif