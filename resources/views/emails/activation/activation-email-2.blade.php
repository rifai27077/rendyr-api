<!DOCTYPE html>
<html lang="en" style="height: 100%">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aktivasi Akun</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
        integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #F4F5F9;
        }

    </style>
</head>

<body class="h-100">

    <div class="container h-100">
        <div class="col-12 my-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4>Hai {{ $data['name'] }}</h4>
                    <div class="card-text mt-2">Terima kasih. Kamu baru saja melakukan pendaftaran akun aplikasi kasir
                        online <span class="font-weight-bold">Kasair</span>
                    </div>
                    <div class="mt-2">Untuk Mengaktifkan Akun Kamu :</div>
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
                    <div class="card-text mt-2">
                        Jika kamu tidak pernah melakukan pendaftaran akun Kasair, mohon abaikan email ini.
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="h4 text-teal" style="text-align: center"><span class="font-weight-bold text-pink"
                            style="font-size: 2rem;">K</span>asair
                    </div>
                    {{-- <div class="text-pink" style="text-align: center">WellMagic Media Digital @ {{ date('Y') }}</div> --}}
                </div>
            </div>
        </div>
    </div>

</body>

</html>
