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
            <h3 class="text-muted text-center">WellMagic Media Digital - Aktivasi Akun</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        @component('mail::subcopy')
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
                            <td>Salin Kode Pendaftaran Ini : {{ $data['code'] }},</td>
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
                <div class="divider"></div>
                <h4 style="font-size: 1.5rem ; text-align: center"><span class="font-weight-bold text-pink"
                        style="font-size: 2rem;">K</span>asair
                </h4>
                <div style="text-align: center" class="text-pink">WellMagic Media Digital @ {{ date('Y') }}</div>
            </div>
        @endcomponent
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            {{-- <div class="text-muted text-center">WellMagic Media Digital @ {{ date('Y') }}</div>
            --}}
        @endcomponent
    @endslot
@endcomponent
