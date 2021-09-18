@if ($purpose == 'select')

    <button class="btn btn-sm btn-success btn-check-varian" data-varian-id="{{ $data->id }}" data-product-id="{{ $productId }}">Tambahkan</button>

@elseif ($purpose == 'cashier')

    <button class="btn btn-sm btn-success btn-check-varian" data-id="{{ $data->id }}" data-manage-stock="{{ $data->product->maintain_stock }}" data-additional-price="{{ $data->additional_price }}" data-varian-name="{{ $data->productVariance->name ?? '' }}" data-varian-id="{{ $data->product_variance_id }}" data-price="{{ $data->product->sales_price ?? 0 }}" data-expired="{{ $data->product->expired }}" data-is-expired="{{ $data->product->is_expired }}" data-manage-stock="{{ $data->product->maintain_stock }}" data-promo-id="{{ $data->promo_id }}" data-promo-amount="{{ $data->product->promo->amount ?? 0 }}" data-name="{{ $data->product->name ?? '' }}" data-product-id="{{ $productId }}">Tambahkan</button>

@elseif ($purpose == 'display')

    <button class="btn btn-sm btn-success btn-edit-varian-additional-price" data-varian-id="{{ $data->product_variance_id }}" data-product-id="{{ $productId }}" data-additional-price="{{ floor($data->additional_price) }}"><i class="fas fa-fw fa-edit"></i></button>
    <button class="btn btn-sm btn-cancel btn-delete-varian" data-varian-id="{{ $data->product_variance_id }}" data-product-id="{{ $productId }}"><i class="fas fa-fw fa-trash-alt"></i></button>

@endif
