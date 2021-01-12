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
        <div class="card shadow-sm">
            <div class="card-body text-dark">
                <h4>Hai {{ $data['name'] }}</h4>
                <div>Terima kasih. Kamu baru saja melakukan pendaftaran akun aplikasi kasir
                    online <span class="font-weight-bold">Kasair</span>
                </div>
                <div style="margin-top: 10px">Untuk Mengaktifkan Akun Kamu :</div>
                <table class="table-borderless">
                    <tr>
                        <td style="padding: 0px; margin: 0px">1. </td>
                        <td>Salin Kode Pendaftaran Ini : <span style="font-weight: 800">{{ $data['code'] }}</span>, </td>
                    </tr>
                    <tr>
                        <td style="padding: 0px; margin: 0px">2. </td>
                        <td>Salin Kode Diatas ke Halaman Berikut <a
                                href="{{ $data['url'] }}?unique={{ $data['token'] }}">Aktivasi
                                Akun Kasair</a></td>
                    </tr>
                </table>
                <div style="margin-top: 10px">
                    Jika kamu tidak pernah melakukan pendaftaran akun Kasair, mohon abaikan email ini.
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
