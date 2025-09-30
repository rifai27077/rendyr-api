<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetPasswordRequest;
use App\Mail\ResetPasswordEmail;
use App\Models\EmailActivationCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Http\Requests\SendResetPasswordEmailRequest;

class ResetPasswordController extends Controller
{

    // send email
    public function sendResetPasswordEmail(SendResetPasswordEmailRequest $req)
    {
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
        try {
            // send email
            Mail::to($req->email)->send(new ResetPasswordEmail([
                'name' => $user->name,
                'code' => $activation->code,
                'url' => config('app.front_end_url') . '/reset-password?verification_code=' . $activation->code,
                'kasair_logo' => env('KASAIR_LOGO')
            ]));
        } catch (\Exception $e) {
            // TODO cron job resend email
        }
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Kode Verifikasi Sudah Dikirim, Harap Periksa Email Anda',
        ]);
    }

    // reset password
    public function resetPassword(ResetPasswordRequest $req)
    {
        $activate = EmailActivationCode::where('code', $req->verification_code)->first();
        // invalid code
        if (!$activate)
            return response()->json([
                'exception' => true,
                'title' => 'Gagal',
                'message' => 'Kode Tidak Valid',
            ], 422);
        // code expired
        if (date('Y-m-d') > $activate->expired_at) {
            $activate->delete();
            return response()->json([
                'exception ' => true,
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
            $activate->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Penggantian Password Berhasil',
            ]);
        });
    }

}
