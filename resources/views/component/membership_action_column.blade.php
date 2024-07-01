<button class="btn my-1 btn-sm btn-cancel shadow-sm btn-delete" data-page="{{ $url }}" data-action="{{ $url . '/' . $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash-alt"></i></button>
<a href="detail.php?id={{ $data->id }}&outlet_id={{ $outlet_id }}" class="btn my-1 btn-sm btn-purple shadow-sm btn-action"><i class="fas fa-fw fa-eye"></i></a>
<button class="btn my-1 btn-sm btn-purple shadow-sm btn-claim-point" data-point-balance="{{ $data->point_balance }}" data-id="{{ $data->id }}">Klaim Poin</button>
