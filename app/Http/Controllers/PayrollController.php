<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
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
            'user_id' => 'required|exists:App\Models\User,id',
            'expense_category_id' => 'required|exists:App\Models\ExpenseCategory,id',
            'amount' => 'required|numeric',
            'period' => 'required|date',
            'payroll_date' => 'required|date',
            'description' => 'nullable',
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = Payroll::where('outlet_id', $req->outlet_id)->get();
            return DataTables::of($data)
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
                return date('M', strtotime($data->created_at));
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
            $payroll = Payroll::create($req->all());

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