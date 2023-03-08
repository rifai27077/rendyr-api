<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionPackageController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|min:3',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
            'description' => 'nullable',
        ]);
    }


    public function index(Request $req)
    {
        try {

            // Query Data
            $data = new SubscriptionPackage();
            $data = $data->where('is_bonus', $req->is_bonus);
            $data = $data->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'subscription-package';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->editColumn('price', function ($data) {
                    return 'Rp ' . number_format($data->price, 0, null, '.');
                })
                ->editColumn('duration', function ($data) {
                    return $data->duration . ' Hari';
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All Data
    public function fetch()
    {
        try {
            // Query Data
            $data = SubscriptionPackage::whereIn('id', [1, 2, 3,4,5,6])->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Data
    public function fetchFree()
    {
        try {
            // Query Data
            // $data = SubscriptionPackage::whereIn('id', [10, 11, 12, 13, 14, 15])->get();
            $data = SubscriptionPackage::whereIn('is_bonus', [1])->orderBy('is_bonus')->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
   
    // Get New Subscribe Data
    public function fetchSubsData()
    {
        try {
            // Query Data
            $data = SubscriptionPackage::where('is_bonus', 2)->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    
    // Get New Subscribe Data
    public function fetchRegular()
    {
        try {
            // Query Data
            $data = SubscriptionPackage::where('is_bonus', 3)->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All Data
    public function fetchHardware()
    {
        try {
            // Query Data
            $data = SubscriptionPackage::whereIn('id', [7, 8, 9])->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message

            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Data
    public function fetchHardwareFree()
    {
        try {
            // Query Data
            $data = SubscriptionPackage::whereIn('id', [16, 17, 18])->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message

            return response()->json($e->getMessage(), 500);
        }
    }


    // Fetch More Outlet Option
    public function fetchMoreOption()
    {
        try {
            $arr = [];
            array_push($arr, SubscriptionPackage::whereIn('id', [1, 2, 3])->get());
            array_push($arr, SubscriptionPackage::whereIn('id', [4, 5, 6])->get());
            array_push($arr, SubscriptionPackage::whereIn('id', [7, 8, 9])->get());
            // Return JSON
            return response()->json($arr);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get One Row Data
    public function get($id)
    {
        try {

            // Query Data
            $data = SubscriptionPackage::whereId($id)->with('Uom:id,name')->first();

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
            $subscriptionPackage = SubscriptionPackage::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $subscriptionPackage->id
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
            $subscriptionPackage = SubscriptionPackage::whereId($id)->first();
            $subscriptionPackage->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $subscriptionPackage->id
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
            SubscriptionPackage::whereId($id)->delete();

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
