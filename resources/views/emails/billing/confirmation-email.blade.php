<style>
    * {
        color: #393F4F;
        font-family: 'Poppins', sans-serif;
    }

</style>

@component('mail::layout')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            <h3 class="text-muted text-center">Kasair - Berlangganan</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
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
                            <td>: {{ $data['package_duration'] }} Hari</td>
                        </tr>
                        <tr>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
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
