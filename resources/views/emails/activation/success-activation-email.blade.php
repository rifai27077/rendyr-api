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
            <h3 class="text-muted text-center">Kasair - Aktivasi Akun</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        @component('mail::subcopy')
            <div class="card shadow-sm">
                <div class="card-body text-dark">
                    <h4>Hai {{ $data['name'] }}</h4>
                    @if ($data['purpose'] == 'new-account')
                        <div>Akun Kamu Sudah Berhasil Di Aktivasi, Selamat Menikmati Layanan Dari Kasair</div>
                        <div>Berikut Pin Toko Kamu <span style="font-weight: 800">{{ $data['outlet_pin'] }}</span></div>
                    @else
                        <div>Outlet Kamu Berhasil Dibuat</div>
                        <div>Nih Pin Outletnya <span style="font-weight: 800">{{ $data['outlet_pin'] }}</span></div>
                    @endif
                    <ul>
                        <li>Pin Diatas Digunakan Fitur Buka / Tutup Toko Kamu</li>
                        <li>Pin Dapat Diubah DiDalam Menu Outlet</li>
                    </ul>
                </div>
            </div>
        @endcomponent
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <img src="http://dev-kasair-api.wellmagicteam.com/image/logo/kasair_header.png" alt="" srcset="" width="120px">
            <div style="text-align: center">&copy; 2021 KASAIR ALL Rights Reserved</div>
        @endcomponent
    @endslot
@endcomponent
