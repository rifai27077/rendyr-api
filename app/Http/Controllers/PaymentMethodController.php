<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PaymentMethodController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = PaymentMethod::orderBy('name');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->orderColumn('name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->addColumn('action', function($data) use($req) {
                $url = 'payment-method';
                $outlet_id = '';
                return view('component.payment_method_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // fetch e-wallet only
    public function fetchEWallet()
    {
        $data = PaymentMethod::where([
            ['outlet_id', 0],
            ['is_e_wallet', 1]
        ])->get();
        return response()->json($data);
    }

    // fetch other payment method only
    public function fetchOtherPaymentMethod()
    {
        $data = PaymentMethod::where([
            ['outlet_id', 0],
            ['is_e_wallet', 2]
        ])->get();
        return response()->json($data);
    }

    // fetch
    public function fetch()
    {
        $data = PaymentMethod::whereIn('is_e_wallet', [0, 3])->where('outlet_id', 0)->get();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = PaymentMethod::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // datatable get by outlet
    public function getByOutlet(Request $req, $outletId)
    {
        $data = PaymentMethod::where('outlet_id', $outletId);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    // fetch by outlet
    public function fetchByOutlet($outletId)
    {
        $data = PaymentMethod::where('outlet_id', $outletId)->get();
        return response()->json($data);
    }

    // store
    public function store(PaymentMethodRequest $req)
    {
        $payment_method = PaymentMethod::create($req->all());
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $payment_method->id
        ]);
    }

    // update
    public function update(Request $req, $id)
    {
        $paymentMethod = PaymentMethod::find($id);
        if (!$paymentMethod)
            return response()->make('', 204);
        $paymentMethod->update($req->except('_method'));
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $paymentMethod->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $paymentMethod = PaymentMethod::find($id);
        if (!$paymentMethod)
            return response()->make('', 204);
        $paymentMethod->delete();
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

    // get for quotation (DO NOT USE! use fetchByOutlet instead)
    public function quotationFetch(Request $req)
    {
        $data = PaymentMethod::where('outlet_id', $req->outlet_id)->get();
        return response()->json($data);
    }

}
