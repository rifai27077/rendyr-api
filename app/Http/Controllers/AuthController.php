<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Constant;
use App\Helpers\EmailActivationHelper;
use App\Http\Requests\NewRegisterRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\SignInRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{

    // register
    public function register(RegisterRequest $req)
    {
        $user = User::where('email', $req->email)->first();
        $arr = EmailActivationHelper::createCompleteUserAccount($req, $user);
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Pembuatan Akun Berhasil',
            'company_id' => $arr['user']->outlet->company_id ?? '',
            'unique' => $arr['activation']->token,
        ]);
    }

    public function newRegister(NewRegisterRequest $req)
    {
        \Log::info('Access Mobile: ', ['request' => $req->all()]);
        $user = User::where('email', $req->email)->first();
        if ($user)
            return response()->json([
                'title' => "user-already-exist",
                'message' => "Email ini sudah terdaftar, apakah anda ingin login menggunakan akun ini?"
            ]);
        return AuthHelper::newRegister($req, $user);
    }

    // new register
    public function registerCaptcha(NewRegisterRequest $req)
    {
        $user = User::where('email', $req->email)->first();
        if ($user)
            return response()->json([
                'title' => "user-already-exist",
                'message' => "Email ini sudah terdaftar, apakah anda ingin login menggunakan akun ini?"
            ]);

        $captchaToken = $req->input('captcha');

        $google = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('app.recaptcha.secret'), // simpan di .env
            'response' => $captchaToken,
            'remoteip' => $req->ip(),
        ])->json();

        \Log::info('RECAPTCHA: ', ['response' => $google, 'request_ip' => $req->ip(), 'captcha_secret' => config('app.recaptcha.secret'), 'captcha_token' => $captchaToken]);

        $ok = ($google['success'] ?? false) === true;
        $score = (float) ($google['score'] ?? 0);
        $action = $google['action'] ?? '';

        if (!$ok || $action !== 'register' || $score < 0.5) {
            return response()->json([
                'message' => 'Kami mendeteksi aktivitas mencurigakan, silakan coba lagi.',
            ], 422);
        }

        return AuthHelper::newRegister($req, $user);
    }

    // sign in
    public function signIn(SignInRequest $req)
    {
        return AuthHelper::signIn($req, $req->email, $req->password, Constant::$AUTH_LOGIN);
    }

    // sign out
    public function signOut(Request $req, $user_id)
    {
        foreach (User::whereId($user_id)->first()->tokens as $user) {
            $user->delete();
        }
        return response()->json(['success']);
    }

    // authorize void - UNUSED
    // public function authorizeVoid(Request $req, $outletId)
    // {
    //     // validation
    //     $validator = Validator::make($req->all(), [
    //         'email' => 'required|email:rfc,dns|exists:users,email',
    //         'password' => 'required',
    //     ], [
    //         'required' => 'Kolom :attribute tidak boleh kosong',
    //         'email' => 'Email tidak valid',
    //         'exists' => 'Email tidak ditemukan'
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422);
    //     }
    //     $authorizedUser = User::where([
    //         ['outlet_id', $outletId],
    //         ['email', $req->email]
    //     ])->first();
    //     if ($authorizedUser) {
    //         if (password_verify($req->password, $authorizedUser->password) && $authorizedUser->userXRole->role_id == Constant::$ROLE_ADMIN || $authorizedUser->userXRole->role_id == Constant::$ROLE_OWNER) {
    //             return response()->json([
    //                 "status" => true,
    //                 "title" => "Akses diterima",
    //             ], 200);
    //         } else {
    //             return response()->json([
    //                 "status" => false,
    //                 "title" => 'Akses ditolak',
    //                 "message" => "Email tidak ditemukan",
    //             ], 422);
    //         }
    //     } else {
    //         return response()->json([
    //             "status" => false,
    //             "title" => 'Akses ditolak',
    //             "message" => "Email tidak ditemukan",
    //         ], 422);
    //     }
    // }

}
