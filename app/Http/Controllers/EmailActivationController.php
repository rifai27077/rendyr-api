<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\EmailActivationHelper;
use App\Mail\SuccessActivationEmail;
use App\Models\Company;
use Illuminate\Support\Facades\Mail;
use App\Models\EmailActivationCode;
use App\Models\Outlet;
use App\Models\User;
use App\Rules\CompanyReferalCode;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class EmailActivationController extends Controller
{

    // Check Token
    public function checkToken(Request $req)
    {
        $data = EmailActivationCode::where('token', $req->unique)->first();
        if ($data === null) {
            $return = false;
        } else {
            $return = true;
        }
        return response()->json($return);
    }

    // Password Validation
    public function passwordValidation(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'password' => 'required|min:4|confirmed',
        ], [
            'required' => 'Password Harus Diisi',
            'min' => 'Password Minimal 4 Digit',
            'confirmed' => 'Konfirmasi Password Tidak Sesuai'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        return response()->json(['title' => 'success']);
    }

    // outlet pin validation
    public function outletPinValidation(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'outlet_pin' => 'required|numeric|digits:6|confirmed',
        ], [
            'required' => 'Pin outlet harus diisi',
            'digits' => 'Pin outlet harus memiliki panjang 6 karakter',
            'numeric' => 'Pin outlet harus berupa angka',
            'confirmed' => 'Konfirmasi Pin outlet Tidak Sesuai'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        return response()->json(['title' => 'success']);
    }

    // Code Validation
    public function codeValidation(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'activation_code' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $activate = EmailActivationCode::where('code', $req->activation_code)->first();
            if ($activate != null) {
                if (date('Y-m-d') > $activate->expired_at) {
                    // Delete Account and its related
                    EmailActivationHelper::deleteAccountData($activate);
                    // Delete Code
                    $activate->delete();
                    // Return Response
                    return response()->json([
                        'expired' => true,
                        'title' => 'error',
                        'message' => 'Kode Sudah Kadaluarsa, Harap Ulangi Proses Registrasi Dari Awal',
                    ], 422);
                } else {
                    // Return Success Message
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Kode Valid',
                    ]);
                }
            } else {
                // Return Error Message
                return response()->json([
                    'invalid' => true,
                    'title' => 'Aktivasi Gagal',
                    'message' => 'Kode Tidak Valid',
                ], 422);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Activate Account
    public function activate(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'password' => 'required|min:4|confirmed',
            'referal_code' => ['nullable', new CompanyReferalCode($req->company_id)],
        ], [
            'password.required' => 'Password Harus Diisi',
            'password.min' => 'Password Minimal 4 Digit',
            'password.confirmed' => 'Konfirmasi Password Tidak Sesuai'
        ]);
        // fail
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $activate = EmailActivationCode::where('token', $req->token)->first();
            // activate account
            $user = User::where('email', $activate->email)->first();
            $newUser = $user;
            $user->is_active = 1;
            $user->password = Hash::make($req->password);
            $user->save();
            // update outlet value
            $outlet = Outlet::whereId($user->outlet_id)->first();
            $outlet->outlet_pin = Crypt::encrypt($req->outlet_pin);
            $outlet->address = $req->address;
            $outlet->save();
            // update company referal code
            $isReferalDiscount = 0;
            if ($req->referal_code != '') {
                $company = Company::find($outlet->company_id);
                $company->referal_code = $req->referal_code;
                $company->save();
                $isReferalDiscount = 1;
            }
            // delete not activated account
            $user = User::where([
                ['email', $activate->email],
                ['is_active', 0]
            ])->delete();
            // inform user by email
            $data = [
                'name' => $newUser->name,
                'purpose' => 'new-account',
                'outlet_pin' => Crypt::decrypt($outlet->outlet_pin ?? '112233'),
                'absence_pin' => $newUser->absence_pin
            ];
            Mail::to($activate->email)->send(new SuccessActivationEmail($data));
            // delete activation code
            $activate->delete();
            // response
            $auth = AuthHelper::signIn($activate->email, $req->password);
            return response()->json([
                'title' => 'success',
                'message' => 'Kode Valid',
                'data' => $auth,
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
