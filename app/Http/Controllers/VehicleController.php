<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class VehicleController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'vehicle_type_id' => 'required|numeric|exists:App\Models\VehicleType,id',
            'name' => 'required|min:3',
            'description' => 'nullable'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'min' => ':attribute minimal 3 digit'
        ], [
            'vehicle_type_id' => 'tipe kendaraan',
            'name' => 'nama'
        ]);
    }


    // Index Page
    public function index(Request $req)
    {
        try {
            // Query Data
            $data = Vehicle::where('outlet_id', $req->outlet_id)->orderBy('created_at', 'DESC');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('vehicle_type_name', function ($data) {
                    return $data->vehicleType->name ?? '';
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All Vehicle Data
    public function fetch(Request $req)
    {
        try {
            $data = Vehicle::where([
                ['outlet_id', $req->outlet_id],
                ['name', 'LIKE', "%$req->search%"]
            ]);
            // get count
            $count = $data->count();
            // paginate
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
                $data = $data->skip($skip)->take($req->limit)->get();
            } else {
                $data = $data->get();
            }
            // transform
            $data = $data->transform(function ($item) {
                $item['vehicle_type_name'] = $item->vehicleType->name ?? '';
                return $item;
            });
            // remove unused data
            $data = $data->map(function ($item) {
                return collect($item)->forget('vehicle_type');
            });
            // Return JSON
            return response()->json([
                'total_row' => $count,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {

            // Query Data
            $data = Vehicle::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->first();
            
            if($data){
                $vehicleType = VehicleType::whereId($data->vehicle_type_id)->first();
                $data->vehicle_type_name = $vehicleType->name ?? '';
            }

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

            // Query Insert Data
            $vehicle = Vehicle::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $vehicle->id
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
            $vehicle = Vehicle::whereId($id)->first();
            $vehicle->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $vehicle->id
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
            Vehicle::whereId($id)->delete();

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
