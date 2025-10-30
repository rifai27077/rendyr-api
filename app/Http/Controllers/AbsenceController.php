<?php

namespace App\Http\Controllers;

use App\Helpers\AbsenceHelper;
use App\Http\Requests\AbsenceRequest;
use App\Models\Absence;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManagerStatic as Image;

class AbsenceController extends Controller
{

    protected $defaultFilePath = "kasair/image/absence/default-profile.svg";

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

    // get today summary data
    public function getTodaySummary(Request $req, $userId)
    {
        $todayPresence = Absence::whereDate('created_at', Carbon::today())->where('user_id', $userId)->first();
        if (!$todayPresence)
            return response()->make('', 204);
        $createdAt = date('Y-m-d', strtotime($todayPresence->created_at));
        $final = [];
        $data = [
            'title' => "Masuk",
            'image' => $todayPresence->come_image,
            'time' => date('Y-m-d H:i:s', strtotime($createdAt . $todayPresence->come_time)),
        ];
        array_push($final, $data);
        if ($todayPresence->return_time && $todayPresence->return_image)
            array_push($final, [
                'title' => "Pulang",
                'image' => $todayPresence->return_image,
                'time' => date('Y-m-d H:i:s', strtotime($createdAt . $todayPresence->return_time)),
            ]);
        // response
        return response()->json($final);
    }

    // advance presence & leave
    public function store(AbsenceRequest $req, $userId)
    {
        $user = User::find($userId);
        if (!$user)
            return response()->make('', 204);
        $todayPresence = Absence::whereDate('created_at', date('Y-m-d'))->where('user_id', $userId)->first();
        // image attribute    
        $image = $req->file('image');
        $compressedImg = Image::make($image->getRealPath());
        $compressedImg->orientate();
        $compressedImg->resize(800, 600, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        })->encode('jpg', 80);
        $filePath = $this->defaultFilePath;
        // insert presence data
        if (!$todayPresence) {
            $imageName = time() . Str::slug($user->name) . '-presence.' . $image->getClientOriginalExtension();
            $filePath = AbsenceHelper::uploadImage($imageName, $compressedImg);
            $absence = new Absence;
            $absence->outlet_id = $req->outlet_id;
            $absence->user_id = $userId;
            $absence->come_time = date("H:i:s");
            $absence->come_image = $filePath;
            $absence->return_time = null;
            $absence->return_image = null;
            $absence->save();
        } else {
            if ($todayPresence->return_time != null && $todayPresence->return_image != null)
                return response()->json([
                    'message' => 'Kehadiran anda sudah lengkap untuk hari ini'
                ], 202);
                $imageName = time() . Str::slug($user->name) . '-leave.' . $image->getClientOriginalExtension();            
            $filePath = AbsenceHelper::uploadImage($imageName, $compressedImg);
            $todayPresence->return_time = date('H:i:s');
            $todayPresence->return_image = $filePath;
            $todayPresence->save();
        }
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Data kehadiran berhasil direkam'
        ]);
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
