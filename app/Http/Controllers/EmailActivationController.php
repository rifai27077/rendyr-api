<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Constant;
use App\Http\Requests\EmailActivationOutletPinRequest;
use App\Http\Requests\EmailActivationPasswordRequest;
use App\Http\Requests\EmailActivationRequest;
use App\Mail\SuccessActivationEmail;
use App\Models\Company;
use Illuminate\Support\Facades\Mail;
use App\Models\EmailActivationCode;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmailActivationController extends Controller
{

    // check token
    public function checkToken(Request $req)
    {
        $data = EmailActivationCode::where('token', $req->unique)->first();
        $data = $data == null ? false : true;
        return response()->json($data);
    }

    // password form validation
    public function passwordValidation(EmailActivationPasswordRequest $req)
    {
        return response()->json(['title' => 'success']);
    }

    // outlet pin form validation
    public function outletPinValidation(EmailActivationOutletPinRequest $req)
    {
        return response()->json(['title' => 'success']);
    }

    // activate account
    public function activate(EmailActivationRequest $req)
    {
        return DB::transaction(function () use ($req) {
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
            if ($req->referal_code != '') {
                $company = Company::find($outlet->company_id);
                $company->referal_code = $req->referal_code;
                $company->save();
            }
            // delete not activated account
            $user = User::where([
                ['email', $activate->email],
                ['is_active', 0]
            ])->delete();
            try {
                // inform user via email
                Mail::to($activate->email)->send(new SuccessActivationEmail([
                    'name' => $newUser->name,
                    'purpose' => 'new-account',
                    'outlet_pin' => Crypt::decrypt($outlet->outlet_pin ?? '112233'),
                    'absence_pin' => $newUser->absence_pin,
                    'kasair_logo' => env('KASAIR_LOGO')
                ]));
            } catch (\Exception $e) {
                // TODO send email to cronjob
            }
            // delete activation code
            $activate->delete();
            // response
            $auth = AuthHelper::signIn($req, $activate->email, $req->password, Constant::$AUTH_ACTIVATION);
            return $auth;
        });
    }

    // activation code form validation - UNUSED
    // public function codeValidation(Request $req)
    // {
    //     $validator = Validator::make($req->all(), [
    //         'activation_code' => 'required',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422);
    //     }
    //     try {
    //         $activate = EmailActivationCode::where('code', $req->activation_code)->first();
    //         if ($activate != null) {
    //             if (date('Y-m-d') > $activate->expired_at) {
    //                 // Delete Account and its related
    //                 EmailActivationHelper::deleteAccountData($activate);
    //                 // Delete Code
    //                 $activate->delete();
    //                 // Return Response
    //                 return response()->json([
    //                     'expired' => true,
    //                     'title' => 'error',
    //                     'message' => 'Kode Sudah Kadaluarsa, Harap Ulangi Proses Registrasi Dari Awal',
    //                 ], 422);
    //             } else {
    //                 // Return Success Message
    //                 return response()->json([
    //                     'title' => 'success',
    //                     'message' => 'Kode Valid',
    //                 ]);
    //             }
    //         } else {
    //             // Return Error Message
    //             return response()->json([
    //                 'invalid' => true,
    //                 'title' => 'Aktivasi Gagal',
    //                 'message' => 'Kode Tidak Valid',
    //             ], 422);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

}
