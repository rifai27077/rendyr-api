@if ($purpose == 'select')

  <button class="btn btn-sm btn-purple btn-check-material" data-stock="{{ $quantity }}" data-material-id="{{ $data->id }}" data-product-id="{{ $productId }}">Tambahkan</button>

@elseif ($purpose == 'display')

    @if ($isRetail == 0)
        <button class="btn btn-sm btn-purple btn-edit-material-quantity" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}" data-quantity="{{ $data->quantity }}"><i class="fas fa-fw fa-edit"></i></button>
        <button class="btn btn-sm btn-purple btn-delete-material" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}"><i class="fas fa-fw fa-trash-alt"></i></button>
    @endif


@endif
