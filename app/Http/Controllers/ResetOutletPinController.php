<?php

namespace App\Http\Controllers;

use App\Mail\ResetOutletPinEmail;
use App\Models\EmailActivationCode;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ResetOutletPinController extends Controller
{

    // reset outlet pin form validation
    private function resetOutletPinValidation(Request $req)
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

    // send verification code form validation
    private function sendVerificationCodeValidation(Request $req)
    {
        return Validator::make($req->all(), [
            'email' => 'required|email:rfc,dns|exists:users,email'
        ], [
            'required' => 'Email harus diisi',
            'email' => 'Email tidak valid',
            'exists' => 'Email tidak terdaftar di kasair'
        ]);
    }

    // send verification code
    public function sendVerificationCode(Request $req)
    {
        $validator = $this->sendVerificationCodeValidation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        $user = User::where([
            ['email', $req->email],
            ['is_active', 1]
        ])->first();
        if (!$user)
            return response()->json([
                'title' => 'failed',
                'message' => 'Akun dengan email tidak terdaftar atau belum di aktivasi',
            ], 422);
        // insert activation code
        $time = date('Y-m-d H:i');
        $expiredAt = date('Y-m-d H:i', strtotime($time .  ' + 20 minutes'));
        $activation = new EmailActivationCode();
        $activation->email = $req->email;
        $activation->user_id = $user->id;
        $activation->expired_at = $expiredAt;
        $activation->token = Str::random(12);
        $activation->code = Str::random(6);
        $activation->save();
        // send email
        try {
            Mail::to($req->email)->send(new ResetOutletPinEmail([
                'name' => $user->name,
                'code' => $activation->code,
                'url' => env('APP_FRONTEND_URL') . '/reset-outlet-pin?verification_code=' . $activation->code,
                'kasair_logo' => env('KASAIR_LOGO')
            ]));
        } catch (\Exception $e) {
            // TODO cronjob resend email
        }
        return response()->json([
            'title' => 'success',
            'message' => 'Kode Verifikasi Sudah Dikirim, Harap Periksa Email Anda',
        ]);
    }

    // reset outlet pin
    public function resetOutletPin(Request $req)
    {
        $validator = $this->resetOutletPinValidation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        $activate = EmailActivationCode::where('code', $req->verification_code)->first();
        if (!$activate)
            return response()->json([
                'invalid' => true,
                'title' => 'Gagal',
                'message' => 'Kode Verifikasi Tidak Valid, harap kirim ulang kode verifikasi',
            ], 422);
        // code expired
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
            return response()->json([
                'title' => 'success',
                'message' => 'Penggantian Pin Outlet Berhasil',
            ]);
        });
    }

}
