<style>
    * {
        color: #393F4F;
        font-family: 'Poppins', sans-serif;
    }

    .divider {
        border-top: 1px solid #e8e5ef;
        margin-top: 15px;
    }

</style>
@component('mail::layout')

    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            <h3 class="text-muted text-center">Kasair - Laporan Penjualan Hari Ini</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        <div class="card shadow-sm">
            <div class="card-body text-dark">
                <h4>Hai {{ $data['name'] }}</h4>
                <div>Laporan Penjualan Tanggal: {{ date('d-m-Y') }}</div>
                @component('mail::table')
                    <table>
                        <thead class="text-center">
                            <th>#</th>
                            <th>Nama</th>
                            <th>E-mail</th>
                            <th>Jenis Order</th>
                            <th>Nominal Transaksi</th>
                            <th>Status</th>
                            <th>Tgl Transaksi</th>
                        </thead>
                        <tbody>
                            @php
                            $i = 1
                            @endphp
                            @foreach ($data['orders'] as $order)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->customer_email }}</td>
                                    <td>{{ $order->order_type_name }}</td>
                                    <td>{{ number_format($order->final_amount, null, null, '.') }}</td>
                                    <td>{{ $order->workstate_name }}</td>
                                    <td>{{ date('d-m-Y', strtotime($order->transaction_date)) }}</td>
                                </tr>
                                @php
                                $i++
                                @endphp
                            @endforeach
                        </tbody>
                    </table>
                @endcomponent
            </div>
        </div>
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <img src="http://dev-kasair-api.wellmagicteam.com/image/logo/kasair_header.png" alt="" srcset="" width="120px">
            <div style="text-align: center">&copy; 2021 KASAIR ALL Rights Reserved</div>
        @endcomponent
    @endslot
@endcomponent
