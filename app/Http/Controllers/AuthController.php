<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $email = strtolower(trim($request->email));
        $password = $request->password;

        $isValid = ($email === 'rendyr' || $email === 'rendyr@jbrendyr.com') && $password === 'RdyJb#77';

        if ($isValid) {
            return response()->json([
                'success' => true,
                'token' => 'mock-admin-access-token-jwt-secret-session-token-jbrendyr',
                'user' => [
                    'id' => '00000000-0000-0000-0000-000000000000',
                    'email' => 'rendyr@jbrendyr.com',
                    'role' => 'super_admin'
                ]
            ]);
        }

        return response()->json([
            'error' => 'Login gagal, periksa email & password Anda'
        ], 401);
    }
}
