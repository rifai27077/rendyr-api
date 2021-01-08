<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Outlet;
use App\Models\UserXRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\ActivationEmail;
use App\Models\EmailActivationCode;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    // Validation
    public function signInvalidation($req)
    {
        $messages = [
            'email.required' => 'Kolom Email tidak boleh kosong',
            'password.required' => 'Kolom :attribute tidak boleh kosong'
        ];
        return Validator::make($req->all(), [
            'email' => 'required|email:rfc',
            'password' => 'required',
        ], $messages);
    }

    public function registerValidation($req)
    {
        $messages = [
            'required' => 'Kolom ini tidak boleh kosong',
            'unique' => 'Email Sudah Terdaftar',
            'password.required' => 'Kolom :attribute tidak boleh kosong',
            'store_type.required' => 'Pilih Jenis Usaha'
        ];
        return Validator::make($req->all(), [
            'name' => 'required',
            'password' => 'required',
            'phone' => 'required|min:10',
            'email' => 'required|email:rfc|unique:users,email',
            'store_type' => 'required'
        ], $messages);
    }


    // Register Function
    public function register(Request $req)
    {
        // Validate
        $validator = $this->registerValidation($req);

        // Fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Success
        try {

            // Create Company
            $company = new Company;
            $company->name = $req->name;
            $company->description = 'Perusahaan ' . $req->name;
            $company->save();

            // Create Outlet
            $outlet = new Outlet;
            $outlet->company_id = $company->id;
            if ($req->store_type == 'else') {
                $outlet->name = 'Toko ' . $req->name;
                $outlet->description = 'Toko ' . $req->name;
            } else {
                $outlet->name = $req->store_type . ' ' . $req->name;
                $outlet->description = $req->store_type . ' ' . $req->name;
            }
            $outlet->code = '00001';
            $outlet->save();

            // Create Owner Account
            $user = new User;
            $user->outlet_id = $outlet->id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->password = Hash::make($req->password);
            $user->description = 'Akun ' . $req->name;
            $user->save();

            // Create Account Role
            $userXRole = new UserXRole;
            $userXRole->outlet_id = $outlet->id;
            $userXRole->user_id = $user->id;
            $userXRole->role_id = 1;
            $userXRole->save();

            // Insert Activation Code
            $time = date('Y-m-d H:i');
            $expiredAt = date('Y-m-d H:i', strtotime($time .  ' + 20 minutes'));
            $activation = new EmailActivationCode;
            $activation->email = $req->email;
            $activation->expired_at = $expiredAt;
            $activation->token = Str::random(12);
            $activation->code = Str::random(6);
            $activation->save();

            // Send Activation Code Via Email
            $data = [
                'name' => $user->name,
                'url' => $req->url,
                'code' => $activation->code,
                'token' => $activation->token
            ];

            // Mail::to($req->email)->send(new ActivationEmail($data));
            Mail::to($req->email)->send(new ActivationEmail($data));

            return response()->json([
                'title' => 'success',
                'message' => 'Pembuatan Akun Berhasil, Check Email Anda Untuk Aktivasi Akun',
                'token' => $user->createToken('KasairToken')->accessToken,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_role_id' => $user->userXRole->role_id,
                'user_role_name' => $user->userXRole->role->name,
                'outlet_id' => $user->outlet_id,
                'outlet_name' => $user->outlet->name,
                'tax' => 0,
                'tax_amount' => 0
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Sign In Function
    public function signIn(Request $req)
    {
        // Validate
        $validator = $this->signInvalidation($req);

        // Fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Success
        try {

            // Check User
            $user = User::where('email', $req->email)->first();
            
            if (!empty($user)) {
                if($user->is_active == 0) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Akun Belum Diaktivasi',
                    ], 422);
                }
                if (date('Y-m-d', strtotime($user->outlet->end_date . ' 14 days')) < date('Y-m-d')) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Outlet Anda Telah Disuspend Karena Menunggak Biaya Langganan, Segera Hubungi Customer Service Kami Untuk Bantuan',
                    ], 422);
                }
                if (Hash::check($req->password, $user->password)) {
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Sign In Berhasil',
                        'token' => $user->createToken('KasairToken')->accessToken,
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'user_email' => $user->email,
                        'user_role_id' => $user->userXRole->role_id,
                        'user_role_name' => $user->userXRole->role->name,
                        'outlet_id' => $user->outlet_id,
                        'outlet_name' => $user->outlet->name,
                        'tax' => $user->outlet->enable_tax,
                        'tax_amount' => $user->outlet->tax_amount
                    ]);
                }
                return response()->json([
                    'title' => 'error',
                    'message' => 'E-mail atau Password Tidak Valid',
                ], 422);
            } else {
                return response()->json([
                    'title' => 'error',
                    'message' => 'E-mail atau Password Tidak Valid',
                ], 422);
            }
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}