<?php

namespace App\Http\Controllers;

use App\Http\Requests\TablesRequest;
use App\Models\Tables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\DataTables;

class TablesController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'table_amount' => 'required'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit'
        ], [
            'name' => 'nama',
            'table_amount' => 'jumlah meja'
        ]);
    }

    // list table
    public function list(Request $req)
    {
        try {
            // Query Data
            $data = Tables::where('outlet_id', $req->outlet_id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'table';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }

    // Get all tables
    public function index(Request $req)
    {
        try {
            $data = Tables::where('outlet_id', $req->outlet_id)->get();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch witch qr code
    public function getCardMode(Request $req)
    {
        $data = Tables::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // search
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'LIKE', "%$req->search%");
        // get count
        $count = $data->count();
        // paginate data
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        $data = $data->transform(function (Tables $item) use ($req) {
            $item['qr_code'] = base64_encode(QrCode::format('png')
                ->style('round')
                ->size(100)
                ->generate(env('SELF_SERVICE_URL') . '?outlet=' . $req->outlet_id . '&table=' . $item->id));
            return $item;
        });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    function downloadQrCode(Request $req, $id)
    {
        if (!$req->has('outlet_id'))
            return response()->make('', 204);
        $data = [
            'qr_code' => base64_encode(QrCode::format('png')
                ->style('round')
                ->size(600)
                ->generate(env('SELF_SERVICE_URL') . '?outlet=' . $req->outlet_id . '&table=' . $id))
        ];
        // response
        return response()->json($data, 200);
    }

    public function get(Request $req, $id)
    {
        try {

            // Query Data
            $data = Tables::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // store table (NEW)
    public function newStore(TablesRequest $req)
    {        
        $arrInsert = [];
        if ($req->has('count_per_floor') && count($req->count_per_floor) > 0) {  // per floor
            $tableCounter = 1;
            foreach ($req->count_per_floor as $index => $countPerFloor) {
                $i = 1;
                while ($i <= intVal($countPerFloor)) {
                    array_push($arrInsert, [
                        'outlet_id' => $req->outlet_id,
                        'name' => "$req->name $tableCounter",
                        'capacity' => $req->people_number,
                        'floor' => "Lantai " . ($index + 1),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);
                    $i++;
                    $tableCounter++;
                }
            }            
        } else {  // single floor
            $i = 1;
            while ($i <= $req->table_amount) {
                array_push($arrInsert, [
                    'outlet_id' => $req->outlet_id,
                    'name' => "$req->name $i",
                    'capacity' => $req->people_number,
                    'floor' => "Lantai Utama",
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
                $i++;
            }            
        }
        if (count($arrInsert) > 0) Tables::insert($arrInsert);
        // return response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data'
        ], 200);
    }

    // store table
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }


        try {

            if ($req->has('floor') && $req->floor != '') {
                for ($i = 1; $i <= $req->table_amount; $i++) {
                    $table = new Tables;
                    $table->outlet_id = $req->outlet_id;
                    $table->name = $req->name . ' ' . $i;
                    $table->floor = $req->floor;
                    $table->save();
                }
            } else {
                for ($i = 1; $i <= $req->table_amount; $i++) {
                    $table = new Tables;
                    $table->outlet_id = $req->outlet_id;
                    $table->name = $req->name . ' ' . $i;
                    $table->floor = "Lantai Utama";
                    $table->save();
                }
            }


            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data'
            ], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(Request $req, $id)
    {
        try {
            $tables = Tables::find($id);
            $tables->update($req->except('_method'));

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $tables->id
            ], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function delete($id)
    {
        try {
            $tables = Tables::where('id', $id);
            $tables->delete();

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
