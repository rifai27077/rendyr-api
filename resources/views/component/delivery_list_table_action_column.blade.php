@if ($purpose == 'courir')
    <a href="detail.php?id={{ $data->id }}&outlet_id={{ $data->outlet_id }}" class="btn btn-sm btn-teal my-1"><i class="fas fa-fw fa-eye"></i> Detail</a>
@elseif ($purpose == 'cashier')
    @if ($data->orderDelivery->workstate_id == 3)
        <button class="btn btn-sm btn-info my-1 btn-check-delivery" data-id="{{ $data->id }}"><i class="fas fa-fw fa-check"></i> Tandai Selesai</button>
    @else
        <button class="btn btn-sm my-1"><i class="fa fa-fw fa-check text-success"></i></button>
    @endif
    <button class="btn btn-sm btn-purple btn-detail-order" data-id="{{ $data->id }}">Detail</button>
@endif
