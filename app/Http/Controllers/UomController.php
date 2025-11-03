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

    public function index(Request $req)
    {
        $data = new Uom();
        if ($req->has('outlet_id') && $req->outlet_id != '')
            $data = $data->whereHas('outletXUom', function (Builder $query) use ($req) {
                $query->where('outlet_id', $req->outlet_id);
            });

        if ($req->has('exclude_product_material_id') && $req->exclude_product_material_id != '')
            $data = $data->whereDoesntHave('productMaterialUnit', function (Builder $query) use ($req) {
                $query->where('product_material_id', $req->exclude_product_material_id);
            });

        if ($req->has('except_id') && $req->except_id != '')
            $data = $data->where('id', '!=', $req->except_id);

        return DataTables::of($data->get())
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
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

    public function get($id)
    {
        $data = Uom::whereId($id)->first();
        return response()->json($data);
    }

    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        $uom = Uom::create($req->all());
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $uom->id
        ]);
    }

    public function update(Request $req, $id)
    {
        $validator = $this->validation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        $uom = Uom::whereId($id)->first();
        $uom->update($req->except('_method'));
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $uom->id
        ]);
    }

    public function delete($id)
    {
        Uom::whereId($id)->delete();
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

    public function fetchOutletXUom(Request $req)
    {
        $data = OutletXUom::where('outlet_id', $req->outlet_id)->get();
        return response()->json($data);
    }

    public function getByOutletXUom(Request $req)
    {
        $data = Uom::whereHas('outletXUom', function (Builder $query) use ($req) {
            $query->where('outlet_id', $req->outlet_id);
        })->get();
        return response()->json($data);
    }

    public function storeOutletXUom(Request $req)
    {
        $validator = $this->validationOutletXUom($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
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
        $data = OutletXUom::where('uom_id', $uom_id)->where('outlet_id', $outlet_id)->first();
        if (!$data)
            return response()->make('', 204);
        $data->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Jenis Satuan!'
        ]);
    }
}
