<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Struk</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        .struct-wrapper {
            font-size: 16px;
            font-weight: bold;
            width: 58mm;
        }
    </style>
</head>
<body>
    
    <div class="row no-gutters">
        <div class="struct-wrapper col-12">
            <div class="px-1">
        
                <div class="struct-header text-center mt-3">
                    <h1><i class="fas fa-fw fa-store fa-lg text-primary"></i></h1>
                    @if (!isset($request))
                        <h4 class="d-block outlet-name">Nama Outlet</h4>
                        <h5 class="d-block outlet-address">Alamat Outlet</h5>
                        <div class="struct-number">Nomor Struk</div>
                    @else
                        <h4 class="d-block outlet-name">{{ $request->outletName }}</h4>
                        <h5 class="d-block outlet-address">{{ $request->outletAddress }}</h5>
                        <div class="struct-number">{{ $request->structNumber }}</div>
                    @endif
                </div>
        
                <div class="my-1" style="border-top: 2px dashed #00f"></div>
        
                <div class="struct-info">
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Tanggal :</div>
                        @if (!isset($request))
                            <div class='struct-date'>{{ date('d-m-Y') }}</div>
                        @else
                            <div class='struct-date'>{{ $request->structDate }}</div>
                        @endif
                    </div>
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Kasir :</div>
                        @if (!isset($request))
                            <div class='cashier-name'>Nama Kasir</div>
                        @else
                            <div class='cashier-name'>{{ $request->cashierName }}</div>
                        @endif
                    </div>
                </div>
        
                <div class="my-1" style="border-top: 2px dashed #00f"></div>
        
                @php
                isset($request) ? $request->couponIsPercent == '1' ? $displayCoupon = ($request->couponAmount * 100) . "%" :
                $displayCoupon = "Rp
                " .
                number_format($request->couponAmount, null, null, '.') : false
                @endphp
        
                <div class="struct-other-info">
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        @if (!isset($request))
                            <div class='struct-voucher-name'>Voucher : Nama Voucher</div>
                            <div class='struct-voucher-amount'>20%</div>
                        @else
                            <div class='struct-voucher-name'>Voucher : {{ $request->voucherName }}</div>
                            <div class='struct-voucher-amount'>{{ $displayCoupon }}</div>
                        @endif
                    </div>
        
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Pembayaran :</div>
                        @if (!isset($request))
                            <div class='struct-payment-method-name'>Metode Bayar</div>
                        @else
                            <div class='struct-payment-method-name'>{{ $request->paymentMethodName }}</div>
                        @endif
                    </div>
                </div>
        
                <div class="my-1" style="border-top: 2px dashed #00f"></div>
        
                <div class="struct-item">
                    @if (!isset($request))
                        <div class='d-flex justify-content-between align-items-center py-1'>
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
                        <div class='d-flex justify-content-between align-items-center py-1'>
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
                            <div class='d-flex justify-content-between align-items-center py-1'>
                                <div>
                                    <div class='d-block struct-item'>{{ $item['product_name'] }}</div>
                                    <div class='d-block struct-item-price'>
                                        {{ $item['quantity'] }} x
                                        Rp {{ number_format($item['product_price'], null, null, '.') }}
                                    </div>
                                </div>
                                <div class='struct-subtotal'>
                                    Rp {{ number_format($item['quantity'] * $item['product_price'], null, null, '.') }}
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
        
                <div class="my-1" style="border-top: 2px dashed #00f"></div>
        
                <div class="struct-summary">
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Total Belanja</div>
                        @if (!isset($request))
                            <div class='struct-text-total'>Rp 1.000.000</div>
                        @else
                            <div class='struct-text-total'>Rp {{ number_format($request->total, null, null, '.') }}</div>
                        @endif
                    </div>
        
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Potongan</div>
                        @if (!isset($request))
                            <div class='struct-text-total'>Rp 1.000.000</div>
                        @else
                            <div class='struct-text-total'>Rp
                                {{ number_format($request->total - $request->totalAfterDiscount, null, null, '.') }}
                            </div>
                        @endif
                    </div>
        
                    <div class='my-1' style='border-top: 2px dashed #00f'></div>
        
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Total Bayar</div>
                        @if (!isset($request))
                            <div class='struct-text-total'>
                                Rp 2.000.000
                            </div>
                        @else
                            <div class='struct-text-total'>
                                Rp {{ number_format($request->totalAfterDiscount, null, null, '.') }}
                            </div>
                        @endif
                    </div>
        
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Bayar</div>
                        @if (!isset($request))
                            <div class='struct-text-pay'>Rp 2.000.000</div>
                        @else
                            <div class='struct-text-pay'>Rp {{ number_format($request->paymentAmount, null, null, '.') }}</div>
                        @endif
                    </div>
        
                    <div class='d-flex justify-content-between align-items-center py-1'>
                        <div>Kembalian</div>
                        @if (!isset($request))
                            <div class='struct-text-change'>Rp 0</div>
                        @else
                            <div class='struct-text-change'>
                                Rp {{ number_format($request->changeAmount, null, null, '.') }}
                            </div>
                        @endif
                    </div>
                </div>
        
            </div>
        </div>
        </div>

</body>
</html>