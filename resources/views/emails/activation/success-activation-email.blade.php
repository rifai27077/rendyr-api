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
                        <div class="mb-2">Selamat Anda berhasil mengaktifkan akun <span style="font-weight: 800">KASAIR - Aplikasi Kasir Online Andalan UMKM</span>. Saatnya mengelola toko dan bisnis Anda jadi lebih mudah dan optimal.</div>
                        <div>Berikut PIN absensi kamu <span style="font-weight: 800">{{ $data['absence_pin'] }}</span></div>
                        <div>Berikut PIN outlet kamu <span style="font-weight: 800">{{ $data['outlet_pin'] }}</span></div>
                    @else
                        <div>Outlet kamu berhasil dibuat</div>
                        <div>Berikut PIN outlet kamu <span style="font-weight: 800">{{ $data['outlet_pin'] }}</span></div>
                    @endif
                    <ul>
                        <li>PIN absensi digunakan untuk melakukan absensi kehadiran di halaman <span style="font-weight: 800">Absensi Pegawai</span></li>
                        <li>PIN outlet digunakan untuk menjalankan fitur <span style="font-weight: 800">Buka / Tutup</span> toko</li>
                        <li>PIN outlet dapat diubah didalam menu outlet</li>
                    </ul>
                    <div>Klik <a href="{{ env('APP_URL') }}">{{ env('APP_URL') }}</a> untuk login.</div>
                </div>
            </div>
        @endcomponent
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <img src="http://dev-kasair-api.wellmagicteam.com/image/logo/Kasair-Logo-baru.png" alt="" srcset="" width="120px">
            <div style="text-align: center">&copy; 2021 KASAIR All Rights Reserved</div>
        @endcomponent
    @endslot
@endcomponent
