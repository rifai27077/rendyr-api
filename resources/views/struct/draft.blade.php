<style>
    .struct-wrapper {
        font-size: 12px;
        font-family: monospace, monospace;
        color: black;
        width: 100% !important;
    }

    .struct-wrapper h4, .struct-wrapper h5 {
        font-size: 12px;
    }

    .image-container {
      /* background: #6b6b6b38; */
    }

    .image {
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      right: 0;
      margin: auto;
    }

</style>

<div class="row no-gutters">
    <div class="struct-wrapper col-12">
        <div class="px-1">

            <div class="text-center">
                @if (isset($purpose))
                    <h4>{{ $purpose }}</h4>
                @endif
            </div>

            <div class="struct-header text-center">
                <div class="struct-number">Order {{ $structNumber }}</div>
            </div>

            <div class="my-1" style="border-top: 2px dashed #00f"></div>

            <div class="struct-info">
                <div class='d-flex justify-content-between align-items-center'>
                    <div>Waktu</div>
                    <div class='struct-date'>{{ $structDate }}</div>
                </div>
            </div>

            <div class="my-1" style="border-top: 2px dashed #00f"></div>

            <div class="struct-other-info">

            <div class="struct-item">
                @if (!isset($request))
                    <div class='d-flex justify-content-between align-items-center'>
                        <div>
                            <div class='d-block struct-item'>Produk 1</div>
                            <div class='d-block struct-item-price'>
                                8 x
                                Rp 90.000
                            </div>
                        </div>
                        <div class='struct-subtotal'>
                            Rp 1.000.000
                        </div>
                    </div>
                    <div class='d-flex justify-content-between align-items-center'>
                        <div>
                            <div class='d-block struct-item'>Produk 2</div>
                            <div class='d-block struct-item-price'>
                                8 x
                                Rp 90.000
                            </div>
                        </div>
                        <div class='struct-subtotal'>
                            Rp 1.000.000
                        </div>
                    </div>
                @else
                    @foreach ($request as $item)
                        <div class='d-flex justify-content-between align-items-center'>
                            <div>
                                <div class='d-block struct-item'>{{ $item['quantity'] }} x {{ $item['product_name'] }}</div>
                                <div>Notes: {{ $item['item_notes'] }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
</div>
