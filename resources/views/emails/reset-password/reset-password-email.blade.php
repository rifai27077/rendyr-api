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
                            <a href="{{ $data['url'] }}?verification_code={{ $data['code'] }}">Reset Password</a>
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
            <div class="d-flex align-items-center image-container">
                <div style='height: 150px; width: 150px; position: relative'>
                    <img src="{{ $data['kasair_logo'] }}" alt="" class="image text-center">
                </div>
            </div>
            <div style="text-align: center">&copy; 2021 KASAIR ALL Rights Reserved</div>
        @endcomponent
    @endslot
@endcomponent
