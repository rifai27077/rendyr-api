<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManagerStatic as Image;

class AbsenceController extends Controller
{

    // validation
    // public function validation($req)
    // {
    //     return Validator::make($req->all(), [
    //         'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
    //         'user_id' => 'required|numeric|exists:App\Models\User,id',
    //     ]);
    // }

    // validation
    public function validation(Request $req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'absence_pin' => 'required'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'exists' => ':attribute tidak valid',
            'image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal :attribute 5Mb',
        ], [
            'outlet_id' => 'Outlet',
            'user_id' => 'Staff',
            'absence_pin' => 'Pin absensi'
        ]);
    }

    // get Users
    public function users($id)
    {
        try {
            $data = User::where('outlet_id', $id)->get();
            return response()->json($data);
        } catch (\Exception $e) {
            return response($e->getMessage, 500);
        }
    }

    // fetch
    public function fetch()
    {
        try {

            // Query Data
            $data = Absence::all();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get($id)
    {
        try {
            // Query Data
            $data = Absence::findOrFail(1);
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get by user
    public function get_absence($id)
    {
        // Query Data
        $data = Absence::where('user_id', $id)->whereDate('created_at', date("Y-m-d"))->first();
        if (!$data)
            return response()->make('', 204);
        $data->formated_come_time = date('d-m-Y', strtotime($data->created_at)) . ' ' . date('H:i', strtotime($data->come_time));
        $data->formated_return_time = date('d-m-Y', strtotime($data->created_at)) . ' ' . date('H:i', strtotime($data->return_time));
        return response()->json($data);
    }

    // presence
    public function presence(Request $req, $userId)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $user = User::find($userId);
            if (!$user) {
                return response()->make('', 204);
            }
            if ($user->absence_pin != $req->absence_pin) {
                return response()->json([
                    'absence_pin' => 'Pin absensi tidak sesuai'
                ], 422);
            }
            if (!$req->hasFile('image')) {
                return response()->json([
                    'image' => 'Harap upload foto absen'
                ], 422);
            }
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            $imageName = "absence-" . time() . "-" . $user->name . "-presence.png";
            $filePath = "kasair/" . $year . "/" . $month . "/images/absence/" . $imageName;
            Storage::disk('s3')->put($filePath, file_get_contents($req->image));
            // upload image s3
            $absence = new Absence;
            $absence->outlet_id = $req->outlet_id;
            $absence->user_id = $userId;
            $absence->come_time = date("H:i:s");
            $absence->come_image = $filePath;
            $absence->return_time = null;
            $absence->return_image = null;
            $absence->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Absensi berhasil',
                'id' => $absence->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // leave
    public function leave(Request $req, $userId)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $absence = Absence::whereDate('created_at', date('Y-m-d'))->where('user_id', $userId)->first();
            if ($absence == null) {
                return response()->json([
                    'absence' => 'Anda belum absensi masuk'
                ], 422);
            }
            $user = User::find($userId);
            if (!$user) {
                return response()->make('', 204);
            }
            if ($user->absence_pin != $req->absence_pin) {
                return response()->json([
                    'absence_pin' => 'Pin absensi tidak sesuai'
                ], 422);
            }
            if (!$req->hasFile('image')) {
                return response()->json([
                    'image' => 'Harap upload foto absen'
                ], 422);
            }
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            $imageName = "absence-" . time() . "-" . $user->name . "-leave.png";
            $filePath = "kasair/" . $year . "/" . $month . "/images/absence/" . $imageName;
            Storage::disk('s3')->put($filePath, file_get_contents($req->image));
            // upload image s3
            $absence->return_time = date('H:i:s');
            $absence->return_image = $filePath;
            $absence->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Absensi berhasil',
                'id' => $absence->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            date_default_timezone_set("Asia/Jakarta");
            // upload image s3
            $image = $req->file('image');
            $image_name = "absence-" . time() . "-" . User::findOrFail($req->user_id)->name . ".png";
            $image->move(public_path('image/absence'), $image_name);
            $absence = new Absence;
            $absence->outlet_id = $req->outlet_id;
            $absence->user_id = $req->user_id;
            $absence->come_time = date("H:i:s");
            $absence->return_time = null;
            $absence->come_image = $image_name;
            $absence->return_image = null;
            $absence->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $absence->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            date_default_timezone_set("Asia/Jakarta");
            // upload image s3
            $image = $req->file('image');
            $image_name = "absence-" . time() . "-" . User::findOrFail($req->user_id)->name . ".png";
            $image->move(public_path('image/absence'), $image_name);
            // Query Insert Data
            $absence = Absence::findOrFail($id);
            $absence->outlet_id = $req->outlet_id;
            $absence->user_id = $req->user_id;
            $absence->come_time = $req->come_time;
            $absence->return_time = date("H:i:s");
            $absence->come_image = $req->old_image;
            $absence->return_image = $image_name;
            $absence->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $absence->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete
    public function delete($id)
    {
        try {
            Absence::whereId($id)->delete();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Mobile insert and update
    public function storeMobile(Request $req)
    {

        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            //Set Default time
            date_default_timezone_set("Asia/Jakarta");

            if ($req->hasFile("image")) {
                // Move image
                $image = $req->file('image');
                dd($image);
                $image_name = "absence-" . time() . "-" . User::findOrFail($req->user_id)->name . ".png";
                $image->move(public_path('image/absence'), $image_name);
            }


            // Query Insert Data
            $absence = new Absence;
            $absence->outlet_id = $req->outlet_id;
            $absence->user_id = $req->user_id;
            $absence->come_time = date("H:i:s");
            $absence->return_time = null;
            $absence->come_image = $image_name;
            $absence->return_image = null;
            $absence->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $absence->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Update Data
    public function updateMobile(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            //Set Default time
            date_default_timezone_set("Asia/Jakarta");

            // Move image
            $image = $req->file('mobile_image');
            $image_name = "absence-" . time() . "-" . User::findOrFail($req->user_id)->name . ".png";
            $image->move(public_path('image/absence'), $image_name);

            // Query Insert Data
            $absence = Absence::findOrFail($id);
            $absence->outlet_id = $req->outlet_id;
            $absence->user_id = $req->user_id;
            $absence->come_time = $req->come_time;
            $absence->return_time = date("H:i:s");
            $absence->come_image = $req->old_image;
            $absence->return_image = $image_name;
            $absence->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $absence->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
