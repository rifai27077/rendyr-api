<center>
  <button class="btn my-1 btn-sm btn-danger btn-delete" data-action="http://localhost:8000/{{ $url }}/{{ $data->id }}" data-method="DELETE"><i class="fas fa-fw fa-trash"></i></button>
  <a href="detail.php?id={{ $data->id }}" class="btn my-1 btn-sm btn-info"><i class="fas fa-fw fa-eye"></i></a>
  <a href="update.php?id={{ $data->id }}" class="btn my-1 btn-sm btn-success"><i class="fas fa-fw fa-pen"></i></a>
</center>