<?php

namespace App\Http\Controllers;

use App\Models\Interaction;
use App\Models\Outlet;
use App\Models\Promo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class InteractionController extends Controller
{

    // Validations
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'interaction_category_id' => 'required',
            'status' => 'required',
            'date' => 'required|date',
            'description' => 'nullable',
            'title' => 'required|min:3'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka'
        ], [
            'description' => 'Keterangan',
            'interaction_category_id' => 'Kategori',
            'date' => 'tanggal',
            'title' => 'Judul'
        ]);
    }

    // Index Page
    public function index(Request $req)
    {
        $data = new Interaction();
        $data = Interaction::where('outlet_id', '!=', 1);

        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            // $paginator = $paginator->where('weighing_date', '>=', $request['start_date']);
            $data = $data->where('date', '>=', $req->startDate);
            $data = $data->where('date', '<=', $req->endDate);
            // $data->whereDate('date', [$req->startDate, $req->endDate]);
        }

        if ($req->has('status') && $req->status != '') {
            $data = $data->where('status', $req->status);
        }

        // Return DataTable
        return DataTables::of($data->orderBy('date', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'interaction';
                $outlet_id = $req->outlet_id;
                return view('component.interaction_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('outlet_name', function ($data) {
                return $data->outlet->name;
            })
            ->addColumn('interaction_category_name', function ($data) {
                return $data->interactionCategory->name ?? '';
            })
            ->addColumn('status_display', function ($data) {
                $status_display = "";
                if ($data->status == 1) {
                    $status_display = "Baru";
                } else if ($data->status == 2) {
                    $status_display = "Sedang ditangani";
                } else if ($data->status == 3) {
                    $status_display = "Selesai";
                } else if ($data->status == 4) {
                    $status_display = "Batal";
                }

                return $status_display;
            })
            ->editColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->date));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Index Page
    public function getByOutlet(Request $req, $outletId)
    {
        $data = Interaction::where('outlet_id', $outletId);

        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->where('date', '>=', $req->startDate);
            $data = $data->where('date', '<=', $req->endDate);
        }

        // Return DataTable
        return DataTables::of($data->orderBy('date', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'interaction';
                $outlet_id = $req->outlet_id;
                return view('component.interaction_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('outlet_name', function ($data) {
                return $data->outlet->name;
            })
            ->addColumn('interaction_category_name', function ($data) {
                return $data->interactionCategory->name ?? '';
            })
            ->addColumn('status_display', function ($data) {
                $status_display = "";
                if ($data->status == 1) {
                    $status_display = "Baru";
                } else if ($data->status == 2) {
                    $status_display = "Sedang ditangani";
                } else if ($data->status == 3) {
                    $status_display = "Selesai";
                } else if ($data->status == 4) {
                    $status_display = "Batal";
                }

                return $status_display;
            })
            ->editColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->date));
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    // Get All Interaction Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = Interaction::whereId($req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Row Data
    public function get($id)
    {
        try {
            // Query Data
            $data = Interaction::whereId($id)->first();
            $outlet = Outlet::whereId($data->outlet_id)->first();
            if ($outlet) {
                $data->outlet_name = $outlet->name;
            }
            $data->interaction_category_name = $data->interactionCategory->name ?? '';
            $status_display = '';
            if ($data->status == 1) {
                $status_display = "Baru";
            } else if ($data->status == 2) {
                $status_display = "Sedang ditangani";
            } else if ($data->status == 3) {
                $status_display = "Selesai";
            } else if ($data->status == 4) {
                $status_display = "Batal";
            }
            $data->status_display = $status_display;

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
            $interaction = new Interaction();
            $interaction->outlet_id = $req->outlet_id;
            $interaction->date = $req->date;
            $interaction->title = $req->title;
            $interaction->description = $req->description;
            $interaction->interaction_category_id = $req->interaction_category_id;
            $interaction->status = $req->status;
            $interaction->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $interaction->id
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

            // Query Insert Data
            $interaction = Interaction::whereId($id)->first();
            $interaction->outlet_id = $req->outlet_id;
            $interaction->title = $req->title;
            $interaction->description = $req->description;
            $interaction->date = $req->date;
            $interaction->interaction_category_id = $req->interaction_category_id;
            $interaction->status = $req->status;
            $interaction->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $interaction->id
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
            Interaction::whereId($id)->delete();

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
