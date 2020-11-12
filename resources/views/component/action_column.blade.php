<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

{{-- Do Not Display for Inventory Page --}}
@if ($url != 'inventory')
  <button class="btn my-1 text-danger btn-sm btn-light shadow-sm btn-action btn-delete" data-action="http://localhost:8000/{{ $url }}/{{ $data->id }}" data-method="DELETE"><i class="far fa-fw fa-trash-alt"></i></button>
  <a href="update.php?id={{ $data->id }}" class="btn text-success my-1 btn-sm btn-light shadow-sm btn-action"><i class="far fa-fw fa-edit"></i></a>
@endif

{{-- Display for All --}}
<a href="detail.php?id={{ $data->id }}" class="btn text-primary my-1 btn-sm btn-light shadow-sm btn-action"><i class="far fa-fw fa-eye"></i></a>