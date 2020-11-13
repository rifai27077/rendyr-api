<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class AbsenceController extends Controller
{

    // Construktor
    public function __construct()
    {

    }

    
    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'user_id' => 'required|numeric|exists:App\Models\User,id',
            // 'come_time' => 'time',
            // 'return_time' => 'time',
        ]);
    }


    // Get Data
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


    // Get 1 Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Absence::findOrFail(1);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function get_absence($id)
    {
        try {

            // Query Data
            $data = Absence::where('user_id',$id)->whereDate('created_at',date("Y-m-d"))->get();

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function get_absen($id)
    {
        try {

            // Query Data
            $data = Absence::where('user_id',$id)->whereDate('created_at',date("Y-m-d"))->get();

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // Store Data
    public function store(Request $req)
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
            $image = $req->file('image');
            $image_name = "absence-".time()."-".User::findOrFail($req->user_id)->name.".png";
            $image->move(public_path('image/absence'),$image_name);
            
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
    public function update(Request $req, $id)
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
            $image = $req->file('image');
            $image_name = "absence-".time()."-".User::findOrFail($req->user_id)->name.".png";
            $image->move(public_path('image/absence'),$image_name);
            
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


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Absence::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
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

            if($req->hasFile("image")){
                // Move image
                $image = $req->file('image');
                $image_name = "absence-".time()."-".User::findOrFail($req->user_id)->name.".png";
                $image->move(public_path('image/absence'),$image_name);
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
            $image_name = "absence-".time()."-".User::findOrFail($req->user_id)->name.".png";
            $image->move(public_path('image/absence'),$image_name);
            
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
