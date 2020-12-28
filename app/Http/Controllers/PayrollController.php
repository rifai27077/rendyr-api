<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'user_id' => 'required|array',
            'user_id.*' => 'required|exists:App\Models\User,id',
            'period' => 'required',
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = Payroll::where('outlet_id', $req->outlet_id);

            if ($req->startDate && $req->endDate) {
                $data->whereBetween('payroll_date', [$req->startDate, $req->endDate]);
            }

            return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('action', function($data) use ($req) {
                $url = 'payroll';
                $outlet_id = $req->outlet_id;
                $role_id = $req->role_id;
                return view('component.action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
            })
            ->addColumn('user_name', function($data) {
                return $data->user->name;
            })
            ->editColumn('payroll_date', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('period', function($data) {
                return date('F', strtotime($data->created_at));
            })
            ->editColumn('amount', function($data) {
                return 'Rp ' . number_format($data->amount, null, null, '.');
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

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
            foreach ($req->user_id as $userId) {
                $payroll = new Payroll;
                $payroll->outlet_id = $req->outlet_id;
                $payroll->user_id = $userId;
                $payroll->amount = Employee::where('user_id', $userId)->first()->salary;
                $payroll->payroll_date = date('Y-m-d');
                $payroll->period = date('Y-m-d', strtotime($req->period));
                $payroll->save();
            }

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $payroll->id
            ]);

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
            $data = Payroll::whereId($id)->with('user:id,name', 'user.userXRole.role')->first();

            // Return JSON
            return response()->json($data);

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
            $payroll = Payroll::whereId($id)->first();
            $payroll->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $payroll->id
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
            Payroll::whereId($id)->delete();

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