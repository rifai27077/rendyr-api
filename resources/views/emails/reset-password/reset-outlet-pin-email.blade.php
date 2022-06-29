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
            <h3 class="text-muted text-center">Kasair - Reset Pin Outlet</h3>
        @endcomponent
    @endslot

    {{-- Subcopy --}}
    @slot('subcopy')
        <div class="card shadow-sm">
            <div class="card-body text-dark">
                <h4>Hai {{ $data['name'] }}</h4>
                <div>
                    <div>Klik tautan berikut untuk mengganti Pin Outlet anda</div>
                    <div><a href="{{ $data['url'] }}">Ganti Pin Outlet (Tautan ini berlaku selama 20 menit)</a></div>
                </div>
                <div style="margin-top: 10px">
                    Jika Anda tidak pernah melakukan Reset Pin Outlet, mohon abaikan email ini.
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
