<style>
    * {
        color: #393F4F;
        font-family: 'Poppins', sans-serif;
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

    /* Main Layout Style */
    table.inner-body {
        width: 900px !important;
    }

    #table,
    #table th,
    #table td {
        border: 1px solid #bfbfbf;
        text-align: center;
    }

    #table td {
        color: #6e6e6e;
    }

    #table th {
        color: white;
        padding-top: 8px !important;
        padding-bottom: 8px !important;
        vertical-align: middle;
    }

    #table thead {
        background-color: #713fbdd0;
        color: white;
    }

    #table {
        border-collapse: collapse;
    }

    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
</style>
@component('mail::layout')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            <h3 class="text-muted text-center">Kasair - Laporan Tutup Toko</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        @if (count($data['orders']) != 0)
            <div style="text-align: center; font-weight: 600">
                <div>Laporan Tutup Toko {{ $data['outlet_name'] }}</div>
                <div style="margin-top: 20px">Periode: {{ $data['time_open'] }} - {{ $data['time_close'] }}</div>
            </div>
            @component('mail::table')
                <div class="table-responsive">
                    <table id="table">
                        <thead>
                            <th>#</th>
                            <th>Nomor Struk</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Jual</th>
                            <th>Subtotal</th>
                            <th>Pajak</th>
                            <th>Total</th>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($data['orders'] as $order)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>{{ $order->order->code ?? '' }}</td>
                                    <td>{{ $order->product_name }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>{{ number_format($order->amount - $order->promo_amount, null, null, '.') }}</td>
                                    <td>{{ number_format($order->total_amount - $order->promo_amount * $order->quantity, null, null, '.') }}
                                    </td>
                                    <td>{{ number_format($order->tax_amount, null, null, '.') }}</td>
                                    <td>{{ number_format($order->final_amount, null, null, '.') }}</td>
                                </tr>
                                @php
                                    $i++;
                                @endphp
                            @endforeach
                            <tr>
                                <td style="color: black">Keseluruhan</td>
                                <td style="color: black" colspan="7">Rp {{ number_format($data['summary'], null, null, '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endcomponent
        @else
            <div style="text-align: center; font-weight: 600">
                Tidak ada Penjualan di Periode {{ $data['time_open'] }} - {{ $data['time_close'] }}
            </div>
        @endif
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <div class="d-flex align-items-center image-container">
                <div style='height: 150px; width: 150px; position: relative'>
                    <img src="{{ $data['kasair_logo'] }}" alt="" class="image text-center">
                </div>
            </div>
            <div style="text-align: center">&copy; 2021 KASAIR ALL Rights Reserved</div>
        @endcomponent
    @endslot
@endcomponent
