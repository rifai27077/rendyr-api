<?php

namespace App\Http\Controllers;

use App\Helpers\BillingHelper;
use App\Helpers\Constant;
use App\Helpers\ProductHelper;
use App\Helpers\EmailActivationHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\ResetPasswordEmail;
use App\Rules\EmailIsActive;
use App\Models\EmailActivationCode;
use App\Models\Outlet;
use App\Models\Usage;
use Carbon\Carbon;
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

    // register account
    public function register(Request $req)
    {
        // validation
        $validator = $this->registerValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $user = User::where('email', $req->email)->first();
            if ($user == null) {
                $arr = EmailActivationHelper::createCompleteUserAccount($req, $user);
            } else {
                $arr = EmailActivationHelper::continueCompleteUserAccount($req, $user);
            }
            $token = $arr['user']->createToken('KasairToken');
            return response()->json([
                'title' => 'success',
                'message' => 'Pembuatan Akun Berhasil, Check Email Anda Untuk Aktivasi Akun',
                'token' => $token->accessToken,
                'user_id' => $arr['user']->id,
                'user_name' => explode(' ', $arr['user']->name)[0],
                'unique' => $arr['activation']->token,
                'user_role_id' => $arr['user']->userXRole->role_id,
                'user_role_name' => $arr['user']->userXRole->role->name,
                'company_id' => $arr['user']->outlet->company_id ?? '',
                'outlet_id' => $arr['user']->outlet_id,
                'outlet_name' => $arr['user']->outlet->name ?? '',
                'tax' => 0,
                'tax_amount' => 0,
                'is_open' => 1
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // sign in
    public function signIn(Request $req)
    {
        // validation
        $validator = $this->signInvalidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            // check user
            $expired = false;
            $user = User::where('email', $req->email)->first();
            if (!empty($user)) {
                $subscriptionStatus = BillingHelper::outletStatus($user->outlet_id);
                $dayDiff = $subscriptionStatus['day_diff'];
                if ($user->is_active == 0) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Akun Belum Diaktivasi',
                    ], 422);
                }
                if ($dayDiff < 0) {
                    $expired = true;
                }
                if (Hash::check($req->password, $user->password)) {
                    ProductHelper::rated($user->outlet_id);
                    $today = Carbon::now()->format('Y-m-d');
                    // check if logged in today
                    $outletLoginToday = Usage::where([
                        ['outlet_id', $user->outlet_id],
                        ['usage_date', $today],
                    ])->first();
                    if (!$outletLoginToday && $user->userXRole->role_id != Constant::$ROLE_OWNER) {
                        // reduce active period
                        $activePeriod = Outlet::find($user->outlet_id);
                        if ($activePeriod->active_period >= 0) {
                            $activePeriod->active_period -= 1;
                            $activePeriod->save();
                            // insert first person login
                            $usage = new Usage();
                            $usage->outlet_id = $user->outlet_id;
                            $usage->user_id = $user->id;
                            $usage->usage_date = $today;
                            $usage->is_first_login = 1;
                            $usage->save();
                        }
                    }

                    $userLoginToday = Usage::where([
                        ['outlet_id', $user->outlet_id],
                        ['user_id', $user->id],
                        ['usage_date', $today]
                    ])->first();

                    if (!$userLoginToday && $user->userXRole->role_id != Constant::$ROLE_OWNER) {
                        $usage = new Usage();
                        $usage->outlet_id = $user->outlet_id;
                        $usage->user_id = $user->id;
                        $usage->usage_date = $today;
                        $usage->save();
                    }

                    $token = $user->createToken('KasairToken');
                    $activePeriod = 0;
                    if ($user->role_id != Constant::$ROLE_OWNER && $user->role_id != Constant::$ROLE_VENDOR) {
                        $activePeriod = $user->outlet->active_period ?? 0;
                    }

                    return response()->json([
                        'title' => 'success',
                        'message' => 'Sign In Berhasil',
                        'token' => $token->accessToken,
                        'user_id' => $user->id,
                        'user_name' => explode(" ", $user->name)[0],
                        'user_email' => $user->email,
                        'user_role_id' => $user->userXRole->role_id,
                        'user_role_name' => $user->userXRole->role->name,
                        'outlet_id' => $user->outlet_id,
                        'outlet_name' => $user->outlet->name,
                        'outlet_phone' => $user->outlet->phone,
                        'tax' => $user->outlet->enable_tax,
                        'tax_amount' => $user->outlet->tax_amount,
                        'membership_discount' => $user->outlet->membership_discount,
                        'is_open' => $user->outlet->is_open,
                        'end_date' => $user->outlet->end_date,
                        'company_id' => $user->outlet->company_id,
                        'expired' => $expired,
                        'active_period' => $activePeriod,
                        'outlet_count' => Outlet::where('company_id', $user->outlet->company_id)->count(),
                        'feature_setting' => $user->outlet->feature_setting,
                        'feature_preset' => $user->outlet->feature_preset ?? 1
                    ]);
                }
                return response()->json([
                    'title' => 'error',
                    'message' => 'Password tidak valid',
                ], 422);
            } else {
                return response()->json([
                    'title' => 'error',
                    'message' => 'Email tidak terdaftar',
                ], 422);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // reset password
    public function resetPassword(Request $req)
    {
        // validation
        $validator = $this->resetPasswordValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $activate = EmailActivationCode::where('code', $req->verification_code)->first();
            if ($activate != null) {
                if (date('Y-m-d') > $activate->expired_at) {
                    // Delete Code
                    $activate->delete();
                    return response()->json([
                        'expired' => true,
                        'title' => 'error',
                        'message' => 'Kode Sudah Kadaluarsa',
                    ], 422);
                } else {
                    // Update User Password
                    User::whereId($activate->user_id)->update([
                        'password' => Hash::make($req->password)
                    ]);
                    // Delete Code
                    $activate->delete();
                    // Return Success Message
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Penggantian Password Berhasil',
                    ]);
                }
            } else {
                return response()->json([
                    'invalid' => true,
                    'title' => 'Gagal',
                    'message' => 'Kode Tidak Valid',
                ], 422);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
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

    // sign out
    public function logout(Request $req, $user_id)
    {
        foreach (User::whereId($user_id)->first()->tokens as $user) {
            $user->delete();
        }
        return response()->json(['success']);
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
        try {
            $user = User::where([
                ['email', $req->email],
                ['is_active', 1]
            ]);
            if ($user->count() != 0) {
                $user = $user->first();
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
                // Send Reset Password Code Via Email
                $data = [
                    'name' => $user->name,
                    'code' => $activation->code,
                    'url' => $req->url
                ];
                Mail::to($req->email)->send(new ResetPasswordEmail($data));
                return response()->json([
                    'title' => 'success',
                    'message' => 'Kode Verifikasi Sudah Dikirim, Harap Periksa Email Anda',
                ]);
            } else {
                return response()->json([
                    'title' => 'failed',
                    'message' => 'Akun dengan email tidak terdaftar atau belum di aktivasi',
                ], 422);
            }
            return response()->json([
                'title' => 'success',
                'message' => 'Kode Verifikasi Sudah Dikirim, Harap Periksa Email Anda',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
