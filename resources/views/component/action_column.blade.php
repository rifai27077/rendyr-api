{{-- Do Not Display for Inventory Page --}}
@if ($url != 'inventory')
  <button class="btn my-1 btn-sm btn-cyan btn-delete" data-action="{{ $_SERVER['HTTP_HOST'] . '/' . $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
  <a href="update.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan btn-action"><i class="fas fa-fw fa-edit"></i></a>
@endif

{{-- Display for All --}}
<a href="detail.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-cyan btn-action"><i class="fas fa-fw fa-eye"></i></a>