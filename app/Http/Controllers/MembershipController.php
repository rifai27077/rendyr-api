<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Membership;

class MembershipController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'customer_id' => 'required|exists:App\Models\Customer,id',
            'membership_type_id' => 'required|exists:membership_types,id',
            'registration_date' => 'required',
        ], [
            'customer_id.required' => 'Harap pilih pelanggan',
            'membership_type_id' => 'Harap pilih tipe member',
            'registration_date' => 'Kolom tanggal daftar tidak boleh kosong'
        ]);
    }

    // Index Page
    public function index(Request $req)
    {
        try {
            $data = Membership::where('outlet_id', $req->outlet_id);
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('registration_date', [$req->startDate, $req->endDate]);
            }
            return DataTables::of($data->orderBy('registration_date', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'membership';
                    $outlet_id = $req->outlet_id;
                    return view('component.membership_action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('membership_type', function ($data) {
                    return $data->membershipType->name ?? '';
                })
                ->addColumn('customer_name', function ($data) {
                    return $data->customer->name ?? '';
                })
                ->addColumn('customer_phone', function ($data) {
                    return $data->customer->phone ?? '';
                })
                ->editColumn('registration_date', function ($data) {
                    return date('d-m-Y', strtotime($data->registration_date));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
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
            $membership = new Membership;
            $membership->outlet_id = $req->outlet_id;
            $membership->customer_id = $req->customer_id;
            $membership->membership_type_id = $req->membership_type_id;
            $membership->registration_date = $req->registration_date;
            $membership->membership_expired = date('Y-m-d', strtotime(date('Y-m-d') . ' + 5 years'));
            $membership->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Member!',
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Claim Point
    public function claimPoint(Request $req, $id)
    {
        try {
            $membership = Membership::whereId($id)->first();
            $membership->point_claimed = $membership->point_claim + $req->point_claim;
            $membership->point_balance = $membership->point_balance - $req->point_claim;
            $membership->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengklaim Poin!',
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
            $data = Membership::with('membershipType', 'customer')->whereId($id)->first();

            // Return JSON
            return response()->json($data);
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
            Membership::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Member!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
