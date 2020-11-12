<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

@if ($purpose == 'select')

  <button class="btn btn-sm btn-light btn-action text-success btn-check-material" data-action="http://localhost:8000/store-product-material-relation" data-stock="{{ $data->inventory->quantity }}" data-material-id="{{ $data->id }}" data-product-id="{{ $productId }}">Tambahkan</button>
    
@elseif ($purpose == 'display')

  @if ($data->is_default == 0)
    <button class="btn btn-sm btn-light btn-action text-teal btn-set-default-material" data-action="http://localhost:8000/set-default-product-material" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}">Set Default</button>
  @endif
  
  <button class="btn btn-sm btn-light btn-action text-success btn-edit-material-quantity" data-action="http://localhost:8000/change-product-material-quantity" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}" data-quantity="{{ $data->quantity }}"><i class="far fa-fw fa-edit"></i></button>
  <button class="btn btn-sm btn-light btn-action text-danger btn-delete-material" data-action="http://localhost:8000/delete-product-material-relation" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}"><i class="far fa-fw fa-trash-alt"></i></button>

@endif