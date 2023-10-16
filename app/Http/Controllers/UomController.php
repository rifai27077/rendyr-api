<?php

namespace App\Http\Controllers;

use App\Models\Uom;
use App\Models\OutletXUom;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UomController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|min:3',
            'description' => 'nullable',
        ]);
    }

    public function validationOutletXUom($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required',
            'uom_id' => 'required',
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = new Uom();
            if ($req->has('outlet_id') && $req->outlet_id != '') {
                $data = $data->whereHas('outletXUom', function (Builder $query) use ($req) {
                    $query->where('outlet_id', $req->outlet_id);
                });
            }

            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'unit-of-measurement';
                    $outlet_id = '';
                    return view('component.uom_action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function fetch($outletId)
    {
        $data = Uom::where('id', '!=', 6)->whereHas('outletXUom', function (Builder $query) use ($outletId) {
            $query->where('outlet_id', $outletId);
        })->get();
        return response()->json($data);
    }

    public function fetchAndroid(Request $req, $outletId)
    {
        $data = Uom::select('id', 'name')
            ->where('id', '!=', 6)
            ->whereHas('outletXUom', function (Builder $query) use ($outletId) {
                $query->where('outlet_id', $outletId);
            });
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'like', "%$req->search%");
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == 'true') {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // Get All Uom Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Uom::whereId($id)->first();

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
            $uom = Uom::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $uom->id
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
            $uom = Uom::whereId($id)->first();
            $uom->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $uom->id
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
            Uom::whereId($id)->delete();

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

    // Get All Uom Data
    public function fetchOutletXUom(Request $req)
    {
        try {

            // Query Data
            $data = OutletXUom::where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getByOutletXUom(Request $req)
    {
        try {

            // Query Data
            $data = Uom::whereHas('outletXUom', function (Builder $query) use ($req) {
                $query->where('outlet_id', $req->outlet_id);
            })->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Data
    public function storeOutletXUom(Request $req)
    {
        $validator = $this->validationOutletXUom($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $data = new OutletXUom();
            $data->outlet_id = $req->outlet_id;
            $data->uom_id = $req->uom_id;
            $data->save();
            // return response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Jenis Satuan!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteOutletXUom($uom_id, $outlet_id)
    {
        try {
            $data = OutletXUom::where('uom_id', $uom_id)->where('outlet_id', $outlet_id)->first();
            if (!$data) {
                return response()->make('', 204);
            }
            $data->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Jenis Satuan!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
