<a href="detail.php?id={{ $data->id }}&outlet_id={{ $data->outlet_id }}" class="btn btn-sm btn-teal my-1"><i class="fas fa-fw fa-eye"></i> Detail</a>
@if ($data->orderDelivery->workstate_id == 3)
  <button class="btn btn-sm btn-teal my-1 btn-check-delivery" data-id="{{ $data->id }}"><i class="fas fa-fw fa-check"></i> Tandai Selesai</button>
@endif