<?php

namespace App\Http\Controllers;

use App\Models\OrderReservation;
use App\Models\Workstate;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrderReservationController extends Controller
{

    // Validation
    public function validation($req)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            // 'workstate_id' => 'required|numeric|exists:App\Models\Workstate,id',
            'customer_id' => 'required|numeric',
            'reservation_date' => 'required|date|after:yesterday',
            'time_begin' => 'required',
            'time_end' => 'required',
            'customer_name' => 'required',
            'phone' => 'required|numeric',
            'email' => 'nullable'
        ];
        if ($req->save_customer == 1) {
            $rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,NULL,id,deleted_at,NULL';
        } else {
            $rules['email'] = 'nullable';
        }
        return Validator::make($req->all(), $rules, [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'after' => ':attribute tidak boleh kemarin',
        ], [
            'reservation_date' => 'Tgl reservasi',
            'time_begin' => 'Waktu mulai',
            'time_end' => 'Waktu selesai',
            'customer_name' => 'Nama pelanggan',
            'phone' => 'Telepon'
        ]);
    }

    // Get All Data For DataTable
    public function index(Request $req)
    {
        try {
            $data = OrderReservation::where('outlet_id', $req->outlet_id)->orderBy('reservation_date');
            // Filter reservation_date
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('reservation_date', [$req->startDate, $req->endDate])->get();
            }
            // DataTable
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('reservation_time', function ($data) {
                    return date('H:i', strtotime($data->time_begin)) . ' s/d ' . date('H:i', strtotime($data->time_end));
                })
                ->editColumn('reservation_date', function ($data) {
                    return date('D, d-m-Y', strtotime($data->reservation_date));
                })
                ->addColumn('action', function ($data) {
                    return view('component.reservation_action_column', compact('data'))->render();
                })
                ->removeColumn('workstate_name')
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function fetch(Request $req)
    {
        try {
            $data = OrderReservation::where('outlet_id', $req->outlet_id)
                ->where("customer_name", "LIKE", "%$req->search%")
                ->orderBy('reservation_date');
            // Filter reservation_date
            if ($req->startDate) {
                $data = $data->whereDate('reservation_date', '>=', $req->startDate);
            }
            if ($req->endDate) {
                $data = $data->whereDate('reservation_date', '<=', $req->endDate);
            }
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('reservation_date', [$req->startDate, $req->endDate])->get();
            }
            // paginate
            if ($req->has('paginate') && $req->paginate == "true") {
                $data = collect($data->get())->forPage($req->page, $req->limit)->values()->all();
            } else {
                $data = $data->get();
            }
            // Return JSON
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Order Reservation Data
    public function store(Request $req)
    {
        // Validate
        $validator = $this->validation($req);
        // Fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Succeed
        try {
            $workstate = Workstate::whereId(9)->first();
            $reservation = DB::transaction(function () use ($req, $workstate) {
                // Query Insert Data
                $reservation = new OrderReservation;
                $reservation->outlet_id = $req->outlet_id;
                $reservation->workstate_id = $workstate->id;
                $reservation->workstate_name = $workstate->name;
                $reservation->reservation_date = $req->reservation_date;
                $reservation->time_begin = $req->time_begin;
                $reservation->time_end = $req->time_end;
                $reservation->customer_name = $req->customer_name;
                $reservation->phone = $req->phone;
                $reservation->email = $req->email;
                $reservation->description = $req->description;
                $reservation->save();
                // Save Customer
                if ($req->save_customer == 1) {
                    $customer = new Customer;
                    $customer->outlet_id = $req->outlet_id;
                    $customer->customer_type_id = 1;
                    $customer->name = $req->customer_name;
                    $customer->email = $req->email;
                    $customer->phone = $req->phone;
                    // $customer->description = '';
                    $customer->save();
                }
                return $reservation;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $reservation->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Change Reservation Status
    public function changeStatus(Request $req)
    {
        try {
            $workstate = Workstate::whereId($req->workstate_id)->first();
            // Query Update Data
            $reservation = OrderReservation::whereId($req->id)->first();
            $reservation->workstate_id = $workstate->id;
            $reservation->workstate_name = $workstate->name;
            $reservation->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Status!',
                'id' => $reservation->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
