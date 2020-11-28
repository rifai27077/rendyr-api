<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller 
{

    // Validation
    public function validation($req)
    {
        $messages = [
            'name.required' => 'Kolom username tidak boleh kosong',
            'password.required' => 'Kolom :attribute tidak boleh kosong'
        ];
        return Validator::make($req->all(), [
            'name' => 'required',
            'password' => 'required',
        ], $messages);
    }


    // Sign In Function
    public function signIn(Request $req)
    {
        // Validate
        $validator = $this->validation($req);

        // Fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Success
        try {
            
            // Check User
            $user = User::where([
                ['name', $req->name],
                ['password', $req->password]
            ])->first();
            if (!empty($user)) {
                return response()->json([
                    'title' => 'success',
                    'message' => 'Sign In Berhasil',
                    'token' => $user->createToken('KasairToken')->accessToken,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_role_id' => $user->userXRole->role_id,
                    'user_role_name' => $user->userXRole->role->name,
                    'outlet_id' => $user->outlet_id,
                ]);
            } else {
                return response()->json([
                    'title' => 'error',
                    'message' => 'Username atau Password Tidak Valid',
                ], 422);
            }

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}