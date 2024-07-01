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

            <div class="struct-header text-center">

                <div class="d-flex justify-content-center align-items-center image-container">
                    <div style='height: 80px; width: 80px; position: relative'>
                        <img src="{{ $imgDir . '/' .$outletImage }}" alt="" class="img-product struct-image image text-center">
                        {{-- <img src="{{ url('/image/outlet/' . $outletImage) }}" alt="" class="img-product struct-image image text-center"> --}}
                    </div>
                </div>

                @if (!isset($request))
                    <h4 class="d-block my-0 outlet-name">Nama Outlet</h4>
                    <h4 class="d-block my-0 outlet-phone">Nomor Telepon Outlet</h4>
                    <h5 class="d-block my-0 outlet-address">Alamat Outlet</h5>
                    <div class="struct-number">Nomor Struk</div>
                @else
                    <h4 class="d-block my-0 outlet-name">{{ $request->outletName }}</h4>
                    <h4 class="d-block my-0 outlet-phone">{{ $request->outletPhone }}</h4>
                    <h5 class="d-block my-0 outlet-address">{{ $request->outletAddress }}</h5>
                    <div class="struct-number">{{ $request->structNumber }}</div>
                @endif
            </div>

            <div class='my-1' style='border-top: 2px dashed #00f'></div>

            <div class="struct-info">
                <div class='d-flex justify-content-between align-items-center'>
                    <div>Tanggal</div>
                    @if (!isset($request))
                        <div class='struct-date'>{{ date('d-m-Y') }}</div>
                    @else
                        <div class='struct-date'>{{ $request->structDate }}</div>
                    @endif
                </div>
                <div class='d-flex justify-content-between align-items-center'>
                    <div>Kasir</div>
                    @if (!isset($request))
                        <div class='cashier-name'>Nama Kasir</div>
                    @else
                        <div class='cashier-name'>{{ $request->cashierName }}</div>
                    @endif
                </div>
            </div>

            <div class='my-1' style='border-top: 2px dashed #00f'></div>

            @php
            isset($request) ? $request->couponIsPercent == '1' ? $displayCoupon = ($request->couponAmount * 100) . "%" :
            $displayCoupon = number_format($request->couponAmount, null, null, '.') : false
            @endphp

            <div class="struct-other-info">
                <div class='d-flex justify-content-between align-items-center'>
                    @if (!isset($request))
                        <div class='struct-voucher'>Kupon</div>
                        <div class='struct-voucher-name'>Nama Kupon</div>
                    @else
                        <div class='struct-voucher'>Kupon</div>
                        <div class='struct-voucher-name'>{{ $request->voucherName }}</div>
                    @endif
                </div>

                <div class='d-flex justify-content-between align-items-center'>
                    @if (!isset($request))
                        <div class='struct-voucher-name'>Nilai Kupon</div>
                        <div class='struct-voucher-amount'>20%</div>
                    @else
                        <div class='struct-voucher-name'>Nilai Kupon</div>
                        <div class='struct-voucher-amount'>{{ $displayCoupon }}</div>
                    @endif
                </div>

                <div class='d-flex justify-content-between align-items-center'>
                    <div>Pembayaran</div>
                    @if (!isset($request))
                        <div class='struct-payment-method-name'>Metode Bayar</div>
                    @else
                        @if ($request->paymentMethodName == 'EDC')
                            <div class='struct-payment-method-name'>{{ $bankName }}</div>
                        @elseif ($request->paymentMethodName == 'E-Wallet')
                            <div class='struct-payment-method-name'>{{ $eWalletName }}</div>
                        @elseif ($request->paymentMethodName == 'Lainnya')
                            <div class='struct-payment-method-name'>{{ $otherPaymentName }}</div>
                        @else
                            <div class='struct-payment-method-name'>{{ $request->paymentMethodName }}</div>
                        @endif
                    @endif
                </div>

            <div class='my-1' style='border-top: 2px dashed #00f'></div>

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
                    @foreach ($request->items as $item)
                        <div class='d-flex justify-content-between align-items-center'>
                            <div>
                                <div class='d-block struct-item'>{{ $item['product_name'] }}</div>
                                <div class='d-block struct-item-price'>
                                    {{ $item['quantity'] }} x
                                    {{ number_format($item['product_price'], null, null, '.') }}
                                </div>
                            </div>
                            <div class='struct-subtotal'>
                                {{ number_format($item['quantity'] * $item['product_price'], null, null, '.') }}
                            </div>
                        </div>
                    @endforeach
                    @if (!$draft)
                        <div>*Notes: {{ $request->notes }}</div>
                    @endif
                @endif
            </div>

            <div class='my-1' style='border-top: 2px dashed #00f'></div>

            <div class="struct-summary">
                <div class='d-flex justify-content-between align-items-center'>
                    <div>Total Belanja</div>
                    @if (!isset($request))
                        <div class='struct-text-total'>Rp 1.000.000</div>
                    @else
                        <div class='struct-text-total'>{{ number_format($request->total, null, null, '.') }}</div>
                    @endif
                </div>

                <div class='d-flex justify-content-between align-items-center'>
                    <div>Potongan</div>
                    @if (!isset($request))
                        <div class='struct-text-total'>Rp 1.000.000</div>
                    @else
                        <div class='struct-text-total'>
                            {{ number_format($request->total - $request->totalAfterDiscount, null, null, '.') }}
                        </div>
                    @endif
                </div>

                <div class='d-flex justify-content-between align-items-center'>
                    <div>Pajak</div>
                    @if (!isset($request))
                        <div class='struct-text-total'>Rp 2.000</div>
                    @else
                        <div class='struct-text-total'>
                            {{ number_format($request->tax, null, null, '.') }}
                        </div>
                    @endif
                </div>

                <div class='my-1 struct-devider' style='border-top: 2px solid #00f'></div>

                <div class='d-flex justify-content-between align-items-center'>
                    <div>Total Bayar</div>
                    @if (!isset($request))
                        <div class='struct-text-total'>
                            Rp 2.000.000
                        </div>
                    @else
                        <div class='struct-text-total'>
                            {{ number_format($request->totalAfterDiscount, null, null, '.') }}
                        </div>
                    @endif
                </div>

                <div class='d-flex justify-content-between align-items-center'>
                    <div>Bayar</div>
                    @if (!isset($request))
                        <div class='struct-text-pay'>Rp 2.000.000</div>
                    @else
                        <div class='struct-text-pay'>{{ number_format($request->paymentAmount, null, null, '.') }}
                        </div>
                    @endif
                </div>

                <div class='d-flex justify-content-between align-items-center'>
                    <div>Kembalian</div>
                    @if (!isset($request))
                        <div class='struct-text-change'>Rp 0</div>
                    @else
                        <div class='struct-text-change'>
                            {{ number_format($request->changeAmount, null, null, '.') }}
                        </div>
                    @endif
                </div>

                <div class='text-center pt-1'>
                    @if (!$draft)
                        <div class="d-block">Terima Kasih</div>
                        <div>*LUNAS*</div>
                    @endif
                </div>

                <div class='text-center pt-1'>
                    <div class="d-block">Powered By KASAIR</div>
                    <div class="d-block">Aplikasi Kasir Online Andalan UMKM</div>
                    <div><i>http://kasair.id</i></div>
                </div>
            </div>

        </div>
    </div>
</div>
