<style>
  .btn-action {
    border: 0.3px solid rgb(220, 220, 220) !important; 
  }
</style>

@if ($purpose == 'select')

  <button class="btn btn-sm btn-light btn-action text-success btn-check-material" data-action="http://localhost:8000/product-material" data-material-id="{{ $data->id }}" data-product-id="{{ $productId }}">Tambahkan</button>
    
@elseif ($purpose == 'display')

  @php
    $disabled = '';
  @endphp

  @if ($data->product_material_id == $data->product->inventory->product_material_id)
   @php $disabled = 'disabled'; @endphp
  @endif

  <button class="btn btn-sm btn-light btn-action text-danger btn-delete-material" {{ $disabled }} data-action="http://localhost:8000/product-material" data-material-id="{{ $data->product_material_id }}" data-product-id="{{ $productId }}"><i class="fas fa-fw fa-times"></i></button>

@endif