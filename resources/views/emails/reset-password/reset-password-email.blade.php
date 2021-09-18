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
            <h3 class="text-muted text-center">Kasair - Reset Password</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        <div class="card shadow-sm">
            <div class="card-body text-dark">
                <h4>Hai {{ $data['name'] }}</h4>
                <div>
                    Ikuti Langkah-langkah dibawah ini untuk reset password akun <span class="font-weight-bold">Kasair</span>
                    anda
                </div>
                <table class="table-borderless">
                    <tr>
                        <td style="padding: 0px; margin: 0px">1. </td>
                        <td>Salin Kode Verifikasi Ini : <span style="font-weight: 800">{{ $data['code'] }}</span></td>
                    </tr>
                    <tr>
                        <td style="padding: 0px; margin: 0px">2. </td>
                        <td>
                            Tempelkan Kode Diatas ke Halaman
                            <a href="{{ $data['url'] }}">Reset Password</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0px; margin: 0px">3. </td>
                        <td>Lalu, Tekan <span style="font-weight: 8000">Tombol Verifikasi</span></td>
                    </tr>
                </table>
                <div style="margin-top: 10px">
                    Jika Anda tidak pernah melakukan Reset Password, mohon abaikan email ini.
                </div>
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
