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
            <div class="card shadow-sm border-light">
                <div class="card-header">
                    Gunakan Code {{ $data['code'] }}, Hanya Berlaku 15 Menit
                </div>
                <div class="card-body">
                    <div class="card-text"><a href="{{ $data['url'] }}?unique={{ $data['token'] }}">Aktivasi</a> Sekarang</div>
                </div>
            </div>
        @endcomponent
    @endslot


    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <div class="text-muted text-center">WellMagic Media Digital @2020</div>
        @endcomponent
    @endslot
@endcomponent
