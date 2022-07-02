<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Constant;
use App\Helpers\EmailActivationHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Rules\EmailIsActive;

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

    // sign out
    public function logout(Request $req, $user_id)
    {
        foreach (User::whereId($user_id)->first()->tokens as $user) {
            $user->delete();
        }
        return response()->json(['success']);
    }

}
