<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\User;
use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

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
            'come_time' => 'time',
            'return_time' => 'time',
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
            $data = Absence::findOrFail($id);

            // Return JSON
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

            // Move image
            $image = $req->file('iamge');
            $image_name = "absence-".time()."-".User::findOrFail($req->user_id)->name;
            $image->move(public_path('image/absence'),$image_name);
            
            // Query Insert Data
            $absence = new Absence;
            $absence->company_id = $req->company_id;
            $absence->user_id = $req->user_id;
            $absence->come_time = $req->come_time;
            $absence->return_time = null;
            $absence->come_image = $image_name;
            $absence->return_image = null;
             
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

            // Query Update Data
            $absence = Absence::whereId($id)->first();
            $absence->update($req->except('_method'));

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

}
