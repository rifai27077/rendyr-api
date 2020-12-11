<a href="detail.php?id={{ $data->id }}"><button class="btn btn-sm btn-cyan"><i class="fas fa-fw fa-eye"></i></button></a>
<button class="btn btn-sm btn-cyan btn-remind-outlet" data-id="{{ $data->id }}"><i class="fas fa-fw fa-paper-plane"></i></button>
@if ($finalDateDiff < -14 && $data->is_suspended == 0)
  <button class="btn btn-sm btn-secondary btn-suspend-outlet" data-id="{{ $data->id }}">Suspend</button>
@endif
