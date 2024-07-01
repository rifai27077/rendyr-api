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
            <div class="d-flex align-items-center image-container">
                <div style='height: 150px; width: 150px; position: relative'>
                    <img src="{{ $data['kasair_logo'] }}" alt="" class="image text-center">
                </div>
            </div>
            <div style="text-align: center">&copy; 2021 KASAIR ALL Rights Reserved</div>
        @endcomponent
    @endslot
@endcomponent
