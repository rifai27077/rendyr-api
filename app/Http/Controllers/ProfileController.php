<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\Password;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class ProfileController extends Controller
{

    // validation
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
            ], [
                'name' => 'Nama',
                'profile_image' => 'Foto profil'
            ]);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $user = User::findOrFail($id);
            if (!$user) {
                return response()->make('', 204);
            }
            // upload image s3
            if ($req->hasFile('profile_image')) {
                // delete old image
                if ($user->profile_image !== 'kasair/image/profile/default-profile.svg') {
                    if (Storage::disk('s3')->exists($user->profile_image)) {
                        Storage::disk('s3')->delete($user->profile_image);
                    }
                }
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                $image = $req->file('profile_image');
                $imageName = Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 50);
                $filePath = "kasair/" . $year . "/" . $month . "/images/profile/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
                $user->profile_image = $filePath;
            }
            $user->outlet_id = $req->outlet_id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // change password
    public function changePassword(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req, $id, 'password');
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $user = User::findOrFail($id);
            // update
            $user->password = Hash::make($req->new_password);
            if ($req->has('absence_pin') && $req->absence_pin != '') {
                $user->absence_pin = $req->absence_pin;
            }
            $user->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
