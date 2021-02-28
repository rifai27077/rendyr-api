<?php

namespace App\Http\Controllers;

use App\Helpers\EmailActivationHelper;
use App\Mail\SuccessActivationEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\EmailActivationCode;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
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


    // Activate Account
    public function activate(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'activation_code' => 'required',
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $activate = EmailActivationCode::where('code', $req->activation_code)->first();
            if ($activate != null) {
                if(date('Y-m-d') > $activate->expired_at) {
                    // Delete Account and its related
                    EmailActivationHelper::deleteAccountData($activate);
                    // Delete Code
                    $activate->delete();
                    // Return Response
                    return response()->json([
                        'expired' => true,
                        'title' => 'error',
                        'message' => 'Kode Sudah Kadaluarsa, Harap Lakukan Proses Registrasi Dari Awal',
                    ], 422);
                } else {
                    // Query Activate Account
                    $user = User::where('email', $activate->email)->first();
                    $newUser = $user;
                    $user->update(['is_active' => 1]);

                    // Delete Not Activated Account
                    $user = User::where([
                        ['email', $activate->email],
                        ['is_active', 0]
                    ])->delete();

                    // Send Email to user to inform his account is successfully activated
                    $data = [
                        'name' => $newUser->name,
                        'purpose' => 'new-account',
                        'outlet_pin' => Crypt::decrypt($newUser->outlet->outlet_pin)
                    ];
                    Mail::to($activate->email)->send(new SuccessActivationEmail($data));

                    // Delete Activation Code
                    $activate->delete();

                    // Return Success Message
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Berhasil Aktivasi Akun, Anda Bisa Login Sekarang!',
                    ]);
                }
            } else {
                // Return Error Message
                return response()->json([
                    'invalid' => true,
                    'title' => 'Gagal',
                    'message' => 'Kode Tidak Valid',
                ], 422);
            }


        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
