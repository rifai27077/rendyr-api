<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

<button class="btn btn-sm btn-light btn-action text-primary btn-reservation-status" data-workstate-id="{{ $data->workstate_id }}" data-id="{{ $data->id }}">{{ $data->workstate_name }}</button>