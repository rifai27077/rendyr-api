<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Constant;
use App\Helpers\EmailActivationHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\ResetPasswordEmail;
use App\Mail\ResetOutletPinEmail;
use App\Models\Outlet;
use App\Rules\EmailIsActive;
use App\Models\EmailActivationCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    // sign in form validation
    public function signInvalidation($req)
    {
        $messages = [
            'email.required' => 'Kolom Email tidak boleh kosong',
            'password.required' => 'Kolom :attribute tidak boleh kosong'
        ];
        return Validator::make($req->all(), [
            'email' => 'required|email:rfc,dns',
            'password' => 'required',
        ], $messages);
    }

    // register form validation
    public function registerValidation($req)
    {
        $messages = [
            'required' => 'Kolom ini tidak boleh kosong',
            'unique' => 'Email Sudah Terdaftar',
            'password.required' => 'Kolom :attribute tidak boleh kosong',
            'store_type.required' => 'Pilih Jenis Usaha',
            'min' => 'Nomor telepon minimal 10 digit'
        ];
        return Validator::make($req->all(), [
            'name' => 'required',
            'phone' => 'required|min:10',
            'email' => ['required', 'email:rfc', new EmailIsActive($req->email)],
            'store_type' => 'required',
            'company_name' => 'required'
        ], $messages);
    }

    // reset password validation
    public function resetPasswordValidation($req)
    {
        return Validator::make($req->all(), [
            'verification_code' => 'required',
            'password' => 'required|min:4',
            'confirm_password' => 'required|same:password'
        ], [
            'required' => 'Kolom harus diisi',
            'min' => 'Password minimal 4 digit',
            'same' => 'Password harus sesuai dengan konfirmasi password'
        ]);
    }

    // reset password validation
    public function resetOutletPinValidation($req)
    {
        return Validator::make($req->all(), [
            'verification_code' => 'required',
            'outlet_pin' => 'required|numeric|digits:6|confirmed',
        ], [
            'required' => ':attribute harus diisi',
            'digits' => ':attribute harus memiliki panjang 6 karakter',
            'confirmed' => 'Konfirmasi :attribute Tidak Sesuai'
        ], [
            'verification_code' => 'Kode verifikasi',
            'outlet_pin' => 'Pin outlet'
        ]);
    }

    // register account
    public function register(Request $req)
    {
        // validation
        $validator = $this->registerValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $user = User::where('email', $req->email)->first();
        $arr = EmailActivationHelper::createCompleteUserAccount($req, $user);
        return response()->json([
            'title' => 'success',
            'message' => 'Pembuatan Akun Berhasil',
            'company_id' => $arr['user']->outlet->company_id ?? '',
            'unique' => $arr['activation']->token,
        ]);
    }

    // sign in
    public function signIn(Request $req)
    {
        $validator = $this->signInvalidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        return AuthHelper::signIn($req, $req->email, $req->password, Constant::$AUTH_LOGIN);
    }

    // authorize void
    public function authorizeVoid(Request $req, $outletId)
    {
        // validation
        $validator = Validator::make($req->all(), [
            'email' => 'required|email:rfc,dns|exists:users,email',
            'password' => 'required',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'email' => 'Email tidak valid',
            'exists' => 'Email tidak ditemukan'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $authorizedUser = User::where([
            ['outlet_id', $outletId],
            ['email', $req->email]
        ])->first();
        if ($authorizedUser) {
            if (password_verify($req->password, $authorizedUser->password) && $authorizedUser->userXRole->role_id == Constant::$ROLE_ADMIN || $authorizedUser->userXRole->role_id == Constant::$ROLE_OWNER) {
                return response()->json([
                    "status" => true,
                    "title" => "Akses diterima",
                ], 200);
            } else {
                return response()->json([
                    "status" => false,
                    "title" => 'Akses ditolak',
                    "message" => "Email tidak ditemukan",
                ], 422);
            }
        } else {
            return response()->json([
                "status" => false,
                "title" => 'Akses ditolak',
                "message" => "Email tidak ditemukan",
            ], 422);
        }
    }

    // reset password
    public function resetPassword(Request $req)
    {
        // validation
        $validator = $this->resetPasswordValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $activate = EmailActivationCode::where('code', $req->verification_code)->first();
        if (!$activate) {
            return response()->json([
                'invalid' => true,
                'title' => 'Gagal',
                'message' => 'Kode Tidak Valid',
            ], 422);
        }
        if (date('Y-m-d') > $activate->expired_at) {
            // delete code
            $activate->delete();
            return response()->json([
                'expired' => true,
                'title' => 'error',
                'message' => 'Kode Sudah Kadaluarsa',
            ], 422);
        }
        return DB::transaction(function () use ($req, $activate) {
            $user = User::find($activate->user_id);
            if (!$user)
                return response()->make('', 204);
            $user->password = Hash::make($req->password);
            $user->save();
            // delete code
            $activate->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Penggantian Password Berhasil',
            ]);
        });
    }

    // reset outlet pin
    public function resetOutletPin(Request $req)
    {
        // validation
        $validator = $this->resetOutletPinValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $activate = EmailActivationCode::where('code', $req->verification_code)->first();
        if (!$activate) {
            return response()->json([
                'invalid' => true,
                'title' => 'Gagal',
                'message' => 'Kode Verifikasi Tidak Valid, harap kirim ulang kode verifikasi',
            ], 422);
        }
        if (date('Y-m-d') > $activate->expired_at) {
            // delete code
            $activate->delete();
            return response()->json([
                'expired' => true,
                'title' => 'error',
                'message' => 'Kode Verifikasi Sudah Kadaluarsa, harap kirim ulang kode verifikasi',
            ], 422);
        }
        return DB::transaction(function () use ($req, $activate) {
            $user = User::find($activate->user_id);
            if (!$user)
                return response()->make('', 204);
            $outlet = Outlet::find($user->outlet_id);
            $outlet->outlet_pin = Crypt::encrypt($req->outlet_pin);
            $outlet->save();
            // delete code
            $activate->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Penggantian Pin Outlet Berhasil',
            ]);
        });
    }

    // send code for reset password
    public function getResetPasswordCode(Request $req)
    {
        // validate
        $validator = Validator::make($req->all(), [
            'email' => 'required|email:rfc,dns|exists:users,email'
        ], [
            'required' => 'Kolom harus diisi',
            'email' => 'Email tidak valid',
            'exists' => 'Email tidak terdaftar'
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $user = User::where([
            ['email', $req->email],
            ['is_active', 1]
        ])->first();
        if (!$user) {
            return response()->json([
                'title' => 'failed',
                'message' => 'Akun dengan email tidak terdaftar atau belum di aktivasi',
            ], 422);
        }
        // Insert Activation Code
        $time = date('Y-m-d H:i');
        $expiredAt = date('Y-m-d H:i', strtotime($time .  ' + 20 minutes'));
        $activation = new EmailActivationCode;
        $activation->email = $req->email;
        $activation->user_id = $user->id;
        $activation->expired_at = $expiredAt;
        $activation->token = Str::random(12);
        $activation->code = Str::random(6);
        $activation->save();
        try {
            // Send Reset Password Code Via Email
            Mail::to($req->email)->send(new ResetPasswordEmail([
                'name' => $user->name,
                'code' => $activation->code,
                'url' => $req->url,
                'kasair_logo' => env('KASAIR_LOGO')
            ]));
        } catch (\Exception $e) {
        }
        return response()->json([
            'title' => 'success',
            'message' => 'Kode Verifikasi Sudah Dikirim, Harap Periksa Email Anda',
        ]);
    }

    // send code for reset outlet pin
    public function getResetOutletPinCode(Request $req)
    {
        // validate
        $validator = Validator::make($req->all(), [
            'email' => 'required|email:rfc,dns|exists:users,email'
        ], [
            'required' => 'Email harus diisi',
            'email' => 'Email tidak valid',
            'exists' => 'Email tidak terdaftar di kasair'
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $user = User::where([
            ['email', $req->email],
            ['is_active', 1]
        ])->first();
        if (!$user) {
            return response()->json([
                'title' => 'failed',
                'message' => 'Akun dengan email tidak terdaftar atau belum di aktivasi',
            ], 422);
        }
        // Insert Activation Code
        $time = date('Y-m-d H:i');
        $expiredAt = date('Y-m-d H:i', strtotime($time .  ' + 20 minutes'));
        $activation = new EmailActivationCode;
        $activation->email = $req->email;
        $activation->user_id = $user->id;
        $activation->expired_at = $expiredAt;
        $activation->token = Str::random(12);
        $activation->code = Str::random(6);
        $activation->save();
        // Send Reset Outlet Pin Code Via Email
        try {
            Mail::to($req->email)->send(new ResetOutletPinEmail([
                'name' => $user->name,
                'code' => $activation->code,
                'url' => env('APP_URL') . '/reset-outlet-pin?verification_code=' . $activation->code,
                'kasair_logo' => env('KASAIR_LOGO')
            ]));
        } catch (\Exception $e) {
            // TODO add cronjob to resend email
        }
        return response()->json([
            'title' => 'success',
            'message' => 'Kode Verifikasi Sudah Dikirim, Harap Periksa Email Anda',
        ]);
    }

    // sign out
    public function logout(Request $req, $user_id)
    {
        foreach (User::whereId($user_id)->first()->tokens as $user) {
            $user->delete();
        }
        return response()->json(['success']);
    }

}
