<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\EmailActivationHelper;
use App\Mail\SuccessActivationEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\EmailActivationCode;
use App\Models\Outlet;
use App\Models\User;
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
        ], [
            'password.required' => 'Password Harus Diisi',
            'password.min' => 'Password Minimal 4 Digit',
            'password.confirmed' => 'Konfirmasi Password Tidak Sesuai'
        ]);
        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Berhasil
        try {
            $activate = EmailActivationCode::where('token', $req->token)->first();
            // if ($activate != null) {
                // if (date('Y-m-d') > $activate->expired_at) {
                //     // Delete Account and its related
                //     EmailActivationHelper::deleteAccountData($activate);
                //     // Delete Code
                //     $activate->delete();
                //     // Return Response
                //     return response()->json([
                //         'expired' => true,
                //         'title' => 'error',
                //         'message' => 'Kode Sudah Kadaluarsa, Harap Ulangi Proses Registrasi Dari Awal',
                //     ], 422);
                // } else {
                    // Query Activate Account
                    $user = User::where('email', $activate->email)->first();
                    $newUser = $user;
                    $user->is_active = 1;
                    $user->password = Hash::make($req->password);
                    $user->save();
                    // Set Outlet Address
                    $outlet = Outlet::whereId($user->outlet_id)->first();
                    $outlet->address = $req->address;
                    $outlet->save();
                    // Delete Not Activated Account
                    $user = User::where([
                        ['email', $activate->email],
                        ['is_active', 0]
                    ])->delete();
                    // Send Email to user to inform his account is successfully activated
                    $data = [
                        'name' => $newUser->name,
                        'purpose' => 'new-account',
                        'outlet_pin' => Crypt::decrypt($newUser->outlet->outlet_pin ?? '112233')
                    ];
                    Mail::to($activate->email)->send(new SuccessActivationEmail($data));
                    // Delete Activation Code
                    $activate->delete();
                    // Return Success Message
                    
                    $auth = AuthHelper::signIn($activate->email,$req->password);
                    // dd($auth);
                    
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Kode Valid',
                        'data' => $auth,
                    ]);

                    
                // }
            // } else {
            //     // Return Error Message
            //     return response()->json([
            //         'invalid' => true,
            //         'title' => 'Aktivasi Gagal',
            //         'message' => 'Kode Tidak Valid',
            //     ], 422);
            // }
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
