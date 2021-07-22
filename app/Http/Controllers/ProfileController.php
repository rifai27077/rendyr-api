<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\Password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{

    // Validation
    public function validation($req, $id, $password = null)
    {
        if ($password) {
            return Validator::make($req->all(), [
                'old_password' => ['required', new Password($id)],
                'new_password' => 'required|min:4|different:old_password|confirmed',
                'absence_pin' => 'digits:6',
            ], [
                'required' => ':attribute tidak boleh kosong',
                'new_password.min' => ':attribute minimal 4 digit',
                'absence_pin.digits' => ':attribute harus 6 digit',
                'different' => 'Password baru tidak boleh sama dengan password lama',
                'confirmed' => 'Konfirmasi password tidak sesuai'
            ], [
                'absence_pin' => 'Pin absensi',
                'old_password' => 'Password lama',
                'new_password' => 'Password baru'
            ]);
        } else {
            return Validator::make($req->all(), [
                'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
                'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
                'name' => 'required|min:4',
                'email' => 'required|email:rfc,dns|unique:users,email,' . $id . ',id,deleted_at,NULL'
            ], [
                'required' => ':attribute tidak boleh kosong',
                'name.min' => ':attribute minimal 4 digit',
                'mimes' => ':attribute harus berformat JPEG, JPG, PNG',
                'max' => 'Ukuran maksimal gambar 3Mb',
                'unique' => 'Email sudah terdaftar',
                'email' => 'Email tidak valid'
            ]. [
                'name' => 'Nama',
                'profile_image' => 'Foto profil'
            ]);
        }
    }


    // Update Page
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req, $id);

        // Fail
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $user = User::findOrFail($id);

            // Check Image
            if ($req->hasFile('profile_image')) {

                // Delete Old Image
                $oldImageName = User::findOrFail($id)->profile_image;
                if (!$oldImageName == 'default-profile.svg') {
                    unlink(public_path('image/profile/' . $oldImageName));
                }

                // Upload Image
                $image = $req->file('profile_image');
                $imageName = Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/profile'), $imageName);
                $user->profile_image = $imageName;
            }

            // Update User Data
            $user->outlet_id = $req->outlet_id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Change Password
    public function changePassword(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req, $id, 'password');

        // Fail
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $user = User::findOrFail($id);

            // Update User Data
            $user->password = Hash::make($req->new_password);
            if ($req->absence_pin != null) {
                $user->absence_pin = $req->absence_pin;
            }
            $user->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
