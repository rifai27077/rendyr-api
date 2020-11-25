@if ($purpose == 'select')

  <button class="btn btn-sm btn-light text-success btn-check-material" data-action="http://localhost:8000/store-product-material-relation" data-stock="{{ $data->inventory->quantity }}" data-material-id="{{ $data->id }}" data-product-id="{{ $productId }}">Tambahkan</button>
    
@elseif ($purpose == 'display')
  
  <button class="btn btn-sm btn-light text-success btn-edit-material-quantity" data-action="http://localhost:8000/change-product-material-quantity" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}" data-quantity="{{ $data->quantity }}"><i class="far fa-fw fa-edit"></i></button>
  <button class="btn btn-sm btn-light text-danger btn-delete-material" data-action="http://localhost:8000/delete-product-material-relation" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}"><i class="far fa-fw fa-trash-alt"></i></button>

@endif