<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

    * {
        color: #393F4F;
        font-family: 'Poppins', sans-serif;
    }

    .text-pink {
        color: #C2359D !important;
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
            <h3 class="text-muted text-center">WellMagic Media Digital - Langganan</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        @component('mail::subcopy')
            <div class="card shadow-sm border-light">
                <div class="card-header">
                    Hai {{ $data['user_name'] }}, Transaksi Langganan Kamu Berhasil
                </div>
                <div class="card-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Outlet</td>
                                <td>: {{ $data['outlet_name'] }}</td>
                            </tr>
                            <tr>
                                <td>Paket Langganan</td>
                                <td>: {{ $data['package_name'] }} | Rp {{ $data['package_price'] }}</td>
                            </tr>
                            <tr>
                                <td>Jangka Waktu Langganan</td>
                                <td>: {{ $data['package_duration'] }}</td>
                            </tr>
                            <tr>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="divider"></div>
                <div class="text-center">
                    <img src="{{ public_path('/image/logo') }}/kasair_header.png" alt="" style="width: 120px;">
                </div>
                <div style="text-align: center" class="text-pink">@ 2021 KASAIR ALL Rights Reserved</div>
            </div>
        @endcomponent
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            {{-- <div class="text-muted text-center">WellMagic Media Digital @2020</div>
            --}}
        @endcomponent
    @endslot
@endcomponent
