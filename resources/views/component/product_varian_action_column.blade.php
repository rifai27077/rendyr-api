@if ($purpose == 'select')

  <button class="btn btn-sm btn-purple btn-check-varian" data-varian-id="{{ $data->id }}" data-product-id="{{ $productId }}">Tambahkan</button>

@elseif ($purpose == 'display')

    <button class="btn btn-sm btn-purple btn-edit-varian-additional-price" data-varian-id="{{ $data->product_variance_id }}" data-product-id="{{ $productId }}" data-additional-price="{{ floor($data->additional_price) }}"><i class="fas fa-fw fa-edit"></i></button>
    <button class="btn btn-sm btn-cancel btn-delete-varian" data-varian-id="{{ $data->product_variance_id }}" data-product-id="{{ $productId }}"><i class="fas fa-fw fa-trash-alt"></i></button>

@endif
